package main

import (
	"net/http"
	"strconv"
	"time"

	"go.laravel.com/db"
	"go.laravel.com/model"
	"go.laravel.com/web"
)

type Author struct {
	ID        int64
	Username  string
	CreatedAt *time.Time
	UpdatedAt *time.Time
}

type Chirp struct {
	ID        int64
	Text      string
	Likes     int64
	AuthorID  int64
	CreatedAt *time.Time
	UpdatedAt *time.Time
	Author    *Author `model:"belongs_to"`
}

type authorResponse struct {
	ID        int64   `json:"id"`
	Username  string  `json:"username"`
	CreatedAt *string `json:"created_at"`
	UpdatedAt *string `json:"updated_at"`
	// Only a single chirp says how many chirps its author has; the feed leaves it out.
	ChirpsCount *int `json:"chirps_count,omitempty"`
}

type chirpResponse struct {
	ID        int64          `json:"id"`
	Text      string         `json:"text"`
	Likes     int64          `json:"likes"`
	AuthorID  int64          `json:"author_id"`
	CreatedAt *string        `json:"created_at"`
	UpdatedAt *string        `json:"updated_at"`
	Author    authorResponse `json:"author"`
}

func timestamp(value *time.Time) *string {
	if value == nil {
		return nil
	}
	formatted := value.UTC().Format("2006-01-02T15:04:05.000000Z")
	return &formatted
}

func serialize(chirp Chirp) chirpResponse {
	return chirpResponse{
		ID: chirp.ID, Text: chirp.Text, Likes: chirp.Likes, AuthorID: chirp.AuthorID,
		CreatedAt: timestamp(chirp.CreatedAt), UpdatedAt: timestamp(chirp.UpdatedAt),
		Author: authorResponse{ID: chirp.Author.ID, Username: chirp.Author.Username,
			CreatedAt: timestamp(chirp.Author.CreatedAt), UpdatedAt: timestamp(chirp.Author.UpdatedAt)},
	}
}

// Every endpoint runs several statements, as an application's does:
//
//	GET  /api/v1/chirps             the count, the page, the page's authors                    3 SELECTs
//	GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has      3 SELECTs
//	POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above  1 UPDATE, 3 SELECTs
//
// BENCHMARK_HYDRATION says how: raw uses the query builder alone, anything else hydrates models.

func index(r *web.Request) *web.Response {
	// Paginate counts and reads the page; With loads the page's authors in one WHERE id IN query.
	page, err := model.Query[Chirp]().With("author").Latest("id").Paginate(r, r.Page(50))
	if err != nil {
		return web.Fail(err)
	}
	return web.JSON(page.Map(serialize))
}

func detail(r *web.Request, chirp Chirp) *web.Response {
	count, err := model.Query[Chirp]().Where("author_id", "=", chirp.AuthorID).Count(r)
	if err != nil {
		return web.Fail(err)
	}
	response := serialize(chirp)
	response.Author.ChirpsCount = &count
	return web.JSON(response)
}

func show(r *web.Request) *web.Response {
	chirp, err := model.Query[Chirp]().With("author").FromRoute(r, "id")
	if err != nil {
		return web.Fail(err)
	}
	return detail(r, chirp)
}

func like(r *web.Request) *web.Response {
	id, ok := routeID(r)
	if !ok {
		return web.Abort(http.StatusNotFound)
	}
	// Counted in the database, so two requests at once never lose a like.
	liked, err := model.Query[Chirp]().Where("id", "=", id).Increment(r, "likes", 1)
	if err != nil {
		return web.Fail(err)
	}
	if liked == 0 {
		return web.Abort(http.StatusNotFound)
	}
	return show(r)
}

func routeID(r *web.Request) (int64, bool) {
	id, err := strconv.ParseInt(r.PathValue("id"), 10, 64)
	return id, err == nil && id > 0
}

type chirpRow struct {
	ID        int64
	Text      string
	Likes     int64
	AuthorID  int64
	CreatedAt *time.Time
	UpdatedAt *time.Time
}

type authorRow struct {
	ID        int64
	Username  string
	CreatedAt *time.Time
	UpdatedAt *time.Time
}

func chirpRows() *db.Query {
	return db.Table("chirps").Select("id", "text", "likes", "author_id", "created_at", "updated_at")
}

func authorRows() *db.Query {
	return db.Table("authors").Select("id", "username", "created_at", "updated_at")
}

func serializeRow(chirp chirpRow, author authorRow) chirpResponse {
	return chirpResponse{
		ID: chirp.ID, Text: chirp.Text, Likes: chirp.Likes, AuthorID: chirp.AuthorID,
		CreatedAt: timestamp(chirp.CreatedAt), UpdatedAt: timestamp(chirp.UpdatedAt),
		Author: authorResponse{ID: author.ID, Username: author.Username,
			CreatedAt: timestamp(author.CreatedAt), UpdatedAt: timestamp(author.UpdatedAt)},
	}
}

func rawIndex(r *web.Request) *web.Response {
	page, err := chirpRows().OrderByDesc("id").Paginate[chirpRow](r, r.Page(50))
	if err != nil {
		return web.Fail(err)
	}
	authors := map[int64]authorRow{}
	if chirps := page.Items(); len(chirps) > 0 {
		ids := make([]int64, 0, 10)
		for _, chirp := range chirps {
			if _, seen := authors[chirp.AuthorID]; !seen {
				authors[chirp.AuthorID] = authorRow{}
				ids = append(ids, chirp.AuthorID)
			}
		}
		rows, err := authorRows().WhereIn("id", ids).Get[authorRow](r)
		if err != nil {
			return web.Fail(err)
		}
		for _, author := range rows {
			authors[author.ID] = author
		}
	}
	return web.JSON(page.Map(func(chirp chirpRow) chirpResponse {
		return serializeRow(chirp, authors[chirp.AuthorID])
	}))
}

func rawDetail(r *web.Request, id int64) *web.Response {
	chirp, err := chirpRows().WhereEq("id", id).First[chirpRow](r)
	if err != nil {
		return web.Fail(err)
	}
	author, err := authorRows().WhereEq("id", chirp.AuthorID).First[authorRow](r)
	if err != nil {
		return web.Fail(err)
	}
	count, err := db.Table("chirps").WhereEq("author_id", chirp.AuthorID).Count(r)
	if err != nil {
		return web.Fail(err)
	}
	response := serializeRow(chirp, author)
	response.Author.ChirpsCount = &count
	return web.JSON(response)
}

func rawShow(r *web.Request) *web.Response {
	id, ok := routeID(r)
	if !ok {
		return web.Abort(http.StatusNotFound)
	}
	return rawDetail(r, id)
}

func rawLike(r *web.Request) *web.Response {
	id, ok := routeID(r)
	if !ok {
		return web.Abort(http.StatusNotFound)
	}
	// Counted in the database, so two requests at once never lose a like.
	liked, err := db.Table("chirps").WhereEq("id", id).Increment(r, "likes", 1)
	if err != nil {
		return web.Fail(err)
	}
	if liked == 0 {
		return web.Abort(http.StatusNotFound)
	}
	return rawDetail(r, id)
}
