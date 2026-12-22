# Music theory helpers for PHP

One small class for notes, frequencies, scales, chords and tempo. No dependencies, PHP 8.0 or newer.

Install it from this repository:

```bash
composer config repositories.music-theory vcs https://github.com/mixbeatly/php-music-theory
composer require mixbeatly/music-theory
```

Or copy `MusicTheory.php` into your project and `require` it.

```php
use Mixbeatly\MusicTheory;

MusicTheory::midi('A4');                 // 69
MusicTheory::frequency('E2');            // 82.41 Hz
MusicTheory::nearest(446.0);             // ['note' => 'A4', 'cents' => 23.4]
MusicTheory::transpose('Bb3', 2);        // C4
MusicTheory::scale('D', 'dorian');       // D E F G A B C
MusicTheory::chord('Am7');               // A C E G
MusicTheory::noteLength(120, 0.125);     // 250 ms, an eighth note
MusicTheory::noteLength(90, 0.125, dotted: true); // 500 ms
MusicTheory::rate(120, 100);             // 0.8333, playback rate
```

## What it is good for

- **Tuners.** `nearest()` turns a detected pitch into a note and an error in cents. You can hear and see the same idea in our [singing pitch checker](https://mixbeatly.com/singing-pitch-checker/).
- **Delay and reverb times.** `noteLength()` gives the milliseconds for any tempo. If you do not know the tempo, measure it with a [BPM detector](https://mixbeatly.com/bpm-detector/).
- **Chord sheets.** `transpose()` and `chord()` move a song to another key. A [key finder](https://mixbeatly.com/key-finder/) tells you where you are starting from.

## Limits worth knowing

- Black notes are always spelled with sharps, so F major gives `A#` rather than `Bb`.
- Everything is equal temperament. Pass another reference as the last argument of `frequency()` or `nearest()` for A = 432 or 442.

## Licence

MIT. Made by [Mixbeatly](https://mixbeatly.com/), a set of free music tools for the browser. Written with help from an AI assistant; every example above has been run.
