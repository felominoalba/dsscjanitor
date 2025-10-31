<?php

namespace App\Http\Controllers;

use App\Enums\SongGenre;
use App\Http\Resources\Enums\SongGenreResource;
use App\Http\Resources\SongResource;
use App\Models\Song;
use App\Models\SongGenreModel;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Song\StoreSongRequest;
use App\Http\Requests\Song\UpdateSongRequest;
use Illuminate\Support\Facades\Redirect;

class SongsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Songs/Index', [
            'songs' => SongResource::collection(
                Song::query()
                    ->latest()
                    ->paginate(20)
                    ->withQueryString()
            ),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Songs/Create', [
            'genres' => SongGenreResource::unwrapped(
                SongGenre::cases()
            ),
        ]);
    }

    public function store(StoreSongRequest $request): RedirectResponse
    {
        $song = Song::create($request->only(
            'title',
            'author',
            'genre',
        ));

        return Redirect::route('songs.show', $song)
            ->withSuccess('Successfully created new song');
    }

    public function show(Song $song): Response
    {
        return Inertia::render('Songs/Show', [
            'song' => SongResource::make($song),
        ]);
    }

    public function edit(Song $song): Response
    {
        return Inertia::render('Songs/Edit', [
            'song' => SongResource::make($song),
            'genres' => SongGenreResource::unwrapped(
                SongGenre::cases()
            ),
        ]);
    }

    public function update(UpdateSongRequest $request, Song $song): RedirectResponse
    {
        $song->update($request->only(
            'title',
            'author',
            'genre',
        ));

        return Redirect::route('songs.show', $song)
            ->withSuccess('Successfully updated song details');
    }

    public function destroy(Song $song): RedirectResponse
    {
        $song->delete();

        return Redirect::route('songs.index')
            ->withSuccess('Song has been deleted');
    }
}
