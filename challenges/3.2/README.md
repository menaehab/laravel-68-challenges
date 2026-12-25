# 3.2 Playlist Tracks

**Topic:** Module 3: Eloquent Relationships

## Purpose
Manage ordered tracks inside playlists with endpoints to attach, reorder, and detach tracks without creating duplicate pivot rows or deleting the underlying tracks.

## What You'll Learn
Configuring `belongsToMany` with extra pivot columns (`withPivot`), preventing duplicates (`syncWithoutDetaching`), updating pivot data (`updateExistingPivot`), and safe `detach()`.

## Idea
`belongsToMany` with pivot data.

## Statement
Link `Playlist` to `Track` with a `position` field, with endpoints to add, reorder and remove without duplicates.

## Detailed Contract

### Database (provided in starter)
- `playlists`: `id`, `name`, `timestamps`.
- `tracks`: `id`, `title`, `artist`, `timestamps`.
- `playlist_track`: `id`, `playlist_id` (FK), `track_id` (FK), `position` (unsigned integer), `timestamps`, unique `(playlist_id, track_id)`.

### Models
- **`App\Models\Playlist`**:
  - `tracks(): BelongsToMany` with `->withPivot('position')->withTimestamps()->orderByPivot('position')`.
- **`App\Models\Track`**:
  - `playlists(): BelongsToMany` with `->withPivot('position')->withTimestamps()`.

### Routes (`routes/api.php`)
| Method | URI | Controller Action | Behavior |
|---|---|---|---|
| `POST` | `/api/playlists/{playlist}/tracks` | `PlaylistTrackController@store` | Validates `track_id` (`required\|exists:tracks,id`) and `position` (`required\|integer\|min:1`). Adds the track with `position` without creating duplicate pivot rows (`syncWithoutDetaching`). Returns `201` (or `200`). |
| `PATCH` | `/api/playlists/{playlist}/tracks/{track}` | `PlaylistTrackController@update` | Validates `position` (`required\|integer\|min:1`). Updates the pivot `position` via `updateExistingPivot`. Returns `200`. |
| `DELETE` | `/api/playlists/{playlist}/tracks/{track}` | `PlaylistTrackController@destroy` | Detaches the track from the playlist without deleting the `Track` record. Returns `204`. |

## Test Cases
- [ ] Attaching a track saves `position` on the pivot table
- [ ] Adding the same track twice creates only one row in `playlist_track`
- [ ] `updateExistingPivot` changes `position`
- [ ] Detaching removes the pivot row and does not delete the `Track`
