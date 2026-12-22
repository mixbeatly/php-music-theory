<?php

declare(strict_types=1);

namespace Mixbeatly;

use InvalidArgumentException;

/**
 * Small music maths helpers: notes, frequencies, scales, chords and tempo.
 * Notes are written as a letter, an optional # or b, and an octave: "A4", "F#3", "Bb2".
 */
final class MusicTheory
{
    public const NOTES = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];

    private const LETTERS = ['C' => 0, 'D' => 2, 'E' => 4, 'F' => 5, 'G' => 7, 'A' => 9, 'B' => 11];

    public const SCALES = [
        'major' => [0, 2, 4, 5, 7, 9, 11],
        'minor' => [0, 2, 3, 5, 7, 8, 10],
        'harmonic minor' => [0, 2, 3, 5, 7, 8, 11],
        'major pentatonic' => [0, 2, 4, 7, 9],
        'minor pentatonic' => [0, 3, 5, 7, 10],
        'blues' => [0, 3, 5, 6, 7, 10],
        'dorian' => [0, 2, 3, 5, 7, 9, 10],
        'mixolydian' => [0, 2, 4, 5, 7, 9, 10],
    ];

    public const CHORDS = [
        '' => [0, 4, 7],
        'm' => [0, 3, 7],
        '7' => [0, 4, 7, 10],
        'maj7' => [0, 4, 7, 11],
        'm7' => [0, 3, 7, 10],
        'dim' => [0, 3, 6],
        'aug' => [0, 4, 8],
        'sus2' => [0, 2, 7],
        'sus4' => [0, 5, 7],
    ];

    private function __construct()
    {
    }

    /** MIDI number of a note. "A4" is 69, "C4" is 60. */
    public static function midi(string $note): int
    {
        if (!preg_match('/^([A-Ga-g])(#|b)?(-?\d+)$/', $note, $m)) {
            throw new InvalidArgumentException("Not a note with an octave: $note");
        }

        $shift = ['#' => 1, 'b' => -1][$m[2]] ?? 0;

        return self::LETTERS[strtoupper($m[1])] + $shift + 12 * ((int) $m[3] + 1);
    }

    /** Note name for a MIDI number, spelled with sharps. */
    public static function name(int $midi): string
    {
        $pitch = (($midi % 12) + 12) % 12;

        return self::NOTES[$pitch] . (intdiv($midi - $pitch, 12) - 1);
    }

    /** Frequency in Hz in equal temperament. */
    public static function frequency(string $note, float $a4 = 440.0): float
    {
        return $a4 * 2 ** ((self::midi($note) - 69) / 12);
    }

    /**
     * Nearest note to a frequency and how far away it is.
     *
     * @return array{note: string, cents: float} negative cents mean flat
     */
    public static function nearest(float $hz, float $a4 = 440.0): array
    {
        if ($hz <= 0) {
            throw new InvalidArgumentException('Frequency must be above zero.');
        }

        $exact = 69 + 12 * log($hz / $a4, 2);
        $midi = (int) round($exact);

        return ['note' => self::name($midi), 'cents' => round(($exact - $midi) * 100, 1)];
    }

    /** Move a note up or down by semitones. */
    public static function transpose(string $note, int $semitones): string
    {
        return self::name(self::midi($note) + $semitones);
    }

    /** @return string[] note names of a scale, without octaves */
    public static function scale(string $root, string $type = 'major'): array
    {
        return self::build($root, self::SCALES[$type] ?? throw new InvalidArgumentException("Unknown scale: $type"));
    }

    /** @return string[] note names of a chord such as "Am7" or "F#sus4" */
    public static function chord(string $symbol): array
    {
        if (!preg_match('/^([A-G](?:#|b)?)(.*)$/', $symbol, $m) || !isset(self::CHORDS[$m[2]])) {
            throw new InvalidArgumentException("Unknown chord: $symbol");
        }

        return self::build($m[1], self::CHORDS[$m[2]]);
    }

    /** Length of a note value in milliseconds. 0.25 is a quarter note, one beat in 4/4. */
    public static function noteLength(float $bpm, float $value = 0.25, bool $dotted = false, bool $triplet = false): float
    {
        if ($bpm <= 0) {
            throw new InvalidArgumentException('Tempo must be above zero.');
        }

        $ms = 60000 / $bpm * $value * 4;

        return $ms * ($dotted ? 1.5 : 1) * ($triplet ? 2 / 3 : 1);
    }

    /** Playback rate that takes a recording from one tempo to another. */
    public static function rate(float $fromBpm, float $toBpm): float
    {
        if ($fromBpm <= 0 || $toBpm <= 0) {
            throw new InvalidArgumentException('Tempo must be above zero.');
        }

        return $toBpm / $fromBpm;
    }

    /**
     * @param int[] $steps
     *
     * @return string[]
     */
    private static function build(string $root, array $steps): array
    {
        $start = self::midi($root . '4');

        return array_map(static fn (int $s): string => rtrim(self::name($start + $s), '0123456789'), $steps);
    }
}
