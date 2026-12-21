use laravel::model::{BelongsTo, model};
use laravel::time::Timestamp;

use super::Author;

#[model]
pub struct Chirp {
    pub id: i64,
    pub text: String,
    #[default]
    pub likes: u32,
    pub author_id: i64,
    pub created_at: Option<Timestamp>,
    pub updated_at: Option<Timestamp>,

    #[belongs_to]
    pub author: BelongsTo<Author>,
}
