//! Every endpoint runs several statements, as an application's does:
//!
//! - `GET  /api/v1/chirps`: the count, the page, the page's authors (3 SELECTs)
//! - `GET  /api/v1/chirps/{id}`: the chirp, its author, how many chirps the author has (3 SELECTs)
//! - `POST /api/v1/chirps/{id}/likes`: one more like (an atomic UPDATE), then the chirp as above

use laravel::pagination::Paginator;
use laravel::prelude::*;
use serde::Serialize;

use crate::models::{Author, Chirp};

/// A single chirp also says how many chirps its author has; the feed leaves that out.
#[derive(Serialize)]
pub struct ChirpDetail {
    #[serde(flatten)]
    chirp: Chirp,
    author: AuthorDetail,
}

#[derive(Serialize)]
pub struct AuthorDetail {
    #[serde(flatten)]
    author: Author,
    chirps_count: u64,
}

pub async fn index() -> laravel::Result<Json<Paginator<Chirp>>> {
    // `paginate` counts and reads the page; `with` loads the page's authors in one `WHERE id IN` query.
    let chirps = Chirp::query()
        .with(Chirp::author)
        .order_by(Chirp::id.desc())
        .paginate(50)
        .await?;

    Ok(Json(chirps))
}

pub async fn show(chirp: Chirp) -> laravel::Result<Json<ChirpDetail>> {
    detail(chirp).await
}

pub async fn like(Params(id): Params<i64>) -> laravel::Result<Json<ChirpDetail>> {
    // Counted in the database, so two requests at once never lose a like.
    let liked = Chirp::query()
        .filter(Chirp::id.eq(id))
        .increment(Chirp::likes, 1)
        .await?;

    if liked == 0 {
        return Err(laravel::abort(404));
    }

    detail(Chirp::query().find_or_fail(id).await?).await
}

async fn detail(chirp: Chirp) -> laravel::Result<Json<ChirpDetail>> {
    let author = Author::query().find_or_fail(chirp.author_id).await?;
    let chirps_count = Chirp::query()
        .filter(Chirp::author_id.eq(chirp.author_id))
        .count()
        .await?;

    Ok(Json(ChirpDetail {
        chirp,
        author: AuthorDetail { author, chirps_count },
    }))
}
