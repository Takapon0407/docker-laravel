<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorksController extends Controller
{
    // ダウンロードできる形式（拡張子 => ボタンの表示）。ファイルは infra/media/README.md の手順で S3 に置く
    private const DOWNLOAD_FORMATS = ['mp3' => 'MP3', 'wav' => 'WAV'];

    public function index(): View
    {
        return view('works.index', ['works' => config()->array('works.list')]);
    }

    /**
     * Rain & Realms のアルバムのページ。キーなしは既定のアルバム（最初に公開した URL を変えないため）
     */
    public function rainAndRealms(?string $album = null): View|RedirectResponse
    {
        $default = config()->string('rain-and-realms.default');
        if ($album === $default) {
            return redirect()->route('works.rain-and-realms', status: 301);
        }
        $key = $album ?? $default;
        $albums = config()->array('rain-and-realms.albums');
        $current = $albums[$key] ?? null;
        abort_unless(is_array($current), 404);

        $mediaBase = config()->string('works.media_url').'/'.trim(self::stringOf($current, 'media_path'), '/');
        $artist = self::stringOf($current, 'artist');

        $tracks = [];
        $totalSeconds = 0;
        foreach ((array) ($current['tracks'] ?? []) as $index => $track) {
            if (! is_array($track)) {
                continue;
            }
            $duration = self::stringOf($track, 'duration');
            $totalSeconds += self::secondsOf($duration) ?? 0;
            $file = self::stringOf($track, 'file');
            $titleEn = self::stringOf($track, 'title_en');
            // ダウンロード用のファイルは、再生用（.m4a）と同じ名前で拡張子だけ違う。保存するときの名前は曲名にする
            $basename = pathinfo($file, PATHINFO_FILENAME);
            $saveAs = sprintf('%s - %02d %s', $artist, $index + 1, $titleEn);
            $downloads = [];
            foreach (self::DOWNLOAD_FORMATS as $extension => $label) {
                $downloads[] = [
                    'label' => $label,
                    'href' => $mediaBase.'/'.rawurlencode($basename.'.'.$extension),
                    'filename' => $saveAs.'.'.$extension,
                ];
            }
            $tracks[] = [
                'no' => $index + 1,
                'title_en' => $titleEn,
                'title_ja' => self::stringOf($track, 'title_ja'),
                'duration' => $duration,
                'src' => $mediaBase.'/'.rawurlencode($file),
                'downloads' => $downloads,
            ];
        }

        // 同じチャンネルのほかのアルバム（ページの下からたどれるようにする）
        $others = [];
        foreach ($albums as $otherKey => $other) {
            if ($otherKey === $key || ! is_array($other)) {
                continue;
            }
            $others[] = [
                'url' => $otherKey === $default ? route('works.rain-and-realms') : route('works.rain-and-realms.album', ['album' => $otherKey]),
                'title' => self::stringOf($other, 'title'),
                'subtitle' => self::stringOf($other, 'subtitle'),
                'cover' => self::stringOf($other, 'cover'),
            ];
        }

        return view('works.rain-and-realms', [
            'album' => $current,
            'tracks' => $tracks,
            'totalMinutes' => (int) round($totalSeconds / 60),
            'others' => $others,
        ]);
    }

    /**
     * 「分:秒」か「時:分:秒」を秒にする（形が違うときは null。設定のすべての曲が読めることは WorksPageTest で確かめる）
     */
    public static function secondsOf(string $duration): ?int
    {
        if (preg_match('/^(?:(\d+):([0-5]\d)|(\d+):([0-5]\d):([0-5]\d))$/', $duration, $matches) !== 1) {
            return null;
        }
        if (($matches[3] ?? '') !== '') {
            return (int) $matches[3] * 3600 + (int) $matches[4] * 60 + (int) $matches[5];
        }

        return (int) $matches[1] * 60 + (int) $matches[2];
    }

    /**
     * @param  array<mixed>  $values
     */
    private static function stringOf(array $values, string $key): string
    {
        $value = $values[$key] ?? '';

        return is_string($value) ? $value : '';
    }
}
