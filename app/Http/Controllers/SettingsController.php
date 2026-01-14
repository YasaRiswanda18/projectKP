<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        $settings = [
            'fullscreen_mode' => Session::get('fullscreen_mode', false),
            'auto_music' => Session::get('auto_music', false),
            'music_volume' => Session::get('music_volume', 50),
            'auto_scroll_speed' => Session::get('auto_scroll_speed', 4000),
            'theme_mode' => Session::get('theme_mode', 'light'),
            'scheduled_music' => Session::get('scheduled_music', true),
            'scheduled_times' => Session::get('scheduled_times', '8'),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Toggle fullscreen mode setting
     */
    public function toggleFullscreen(Request $request)
    {
        try {
            $fullscreen = $request->boolean('fullscreen_mode');
            Session::put('fullscreen_mode', $fullscreen);
            
            return response()->json([
                'success' => true,
                'message' => $fullscreen ? 'Mode fullscreen diaktifkan' : 'Mode fullscreen dinonaktifkan',
                'fullscreen' => $fullscreen
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update music settings - Enhanced version
     */
    public function updateMusic(Request $request)
    {
        try {
            $request->validate([
                'auto_music' => 'boolean',
                'music_volume' => 'integer|min:0|max:100'
            ]);

            $autoMusic = $request->boolean('auto_music');
            $volume = $request->input('music_volume', 50);

            Session::put('auto_music', $autoMusic);
            Session::put('music_volume', $volume);
            
            $message = $autoMusic ? 
                "Musik otomatis diaktifkan (Volume: {$volume}%)" : 
                'Musik otomatis dinonaktifkan';
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'auto_music' => $autoMusic,
                'music_volume' => $volume
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update scroll speed setting
     */
    public function updateScrollSpeed(Request $request)
    {
        try {
            $request->validate([
                'auto_scroll_speed' => 'required|integer|min:1000|max:10000'
            ]);

            $speed = $request->input('auto_scroll_speed');
            Session::put('auto_scroll_speed', $speed);
            
            // Convert speed to readable format
            $speedText = match($speed) {
                2000 => 'Sangat Cepat (2s)',
                3000 => 'Cepat (3s)', 
                4000 => 'Normal (4s)',
                5000 => 'Lambat (5s)',
                6000 => 'Sangat Lambat (6s)',
                default => $speed . 'ms'
            };
            
            return response()->json([
                'success' => true,
                'message' => "Kecepatan scroll diubah ke: {$speedText}",
                'auto_scroll_speed' => $speed
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kecepatan tidak valid. Harus antara 1000-10000ms',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update theme mode setting
     */
    public function updateTheme(Request $request)
    {
        try {
            $request->validate([
                'theme_mode' => 'required|in:light,dark,auto'
            ]);

            $theme = $request->input('theme_mode');
            Session::put('theme_mode', $theme);
            
            $themeText = match($theme) {
                'light' => '☀️ Light Mode',
                'dark' => '🌙 Dark Mode',
                'auto' => '🔄 Auto (Sistem)',
                default => $theme
            };
            
            return response()->json([
                'success' => true,
                'message' => "Tema diubah ke: {$themeText}",
                'theme_mode' => $theme
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tema tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current settings as JSON
     */
    public function getSettings()
    {
        try {
            $settings = [
                'fullscreen_mode' => Session::get('fullscreen_mode', false),
                'auto_music' => Session::get('auto_music', false),
                'music_volume' => Session::get('music_volume', 50),
                'auto_scroll_speed' => Session::get('auto_scroll_speed', 4000),
                'theme_mode' => Session::get('theme_mode', 'light'),
                'scheduled_music' => Session::get('scheduled_music', true),
                'scheduled_times' => Session::get('scheduled_times', '8'),
            ];

            return response()->json([
                'success' => true,
                'settings' => $settings,
                'message' => 'Settings berhasil dimuat'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset all settings to default
     */
    public function resetSettings()
    {
        try {
            // Clear all settings from session
            Session::forget([
                'fullscreen_mode', 
                'auto_music', 
                'music_volume', 
                'auto_scroll_speed', 
                'theme_mode',
                'scheduled_music', 
                'scheduled_times'
            ]);
            
            // Set default values
            Session::put([
                'fullscreen_mode' => false,
                'auto_music' => false,
                'music_volume' => 50,
                'auto_scroll_speed' => 4000,
                'theme_mode' => 'light',
                'scheduled_music' => true,
                'scheduled_times' => '8'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => '🔄 Semua pengaturan berhasil direset ke default',
                'settings' => [
                    'fullscreen_mode' => false,
                    'auto_music' => false,
                    'music_volume' => 50,
                    'auto_scroll_speed' => 4000,
                    'theme_mode' => 'light',
                    'scheduled_music' => true,
                    'scheduled_times' => '8'
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat reset: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test music autoplay capability
     */
    public function testMusicAutoplay(Request $request)
    {
        try {
            $userAgent = $request->header('User-Agent');
            $isChrome = strpos($userAgent, 'Chrome') !== false;
            $isFirefox = strpos($userAgent, 'Firefox') !== false;
            $isSafari = strpos($userAgent, 'Safari') !== false && strpos($userAgent, 'Chrome') === false;
            
            $autoplaySupport = [
                'chrome' => $isChrome,
                'firefox' => $isFirefox,
                'safari' => $isSafari,
                'likely_blocked' => $isSafari || $isFirefox // Safari and Firefox are more restrictive
            ];
            
            return response()->json([
                'success' => true,
                'message' => 'Browser autoplay capability checked',
                'autoplay_support' => $autoplaySupport,
                'recommendation' => $autoplaySupport['likely_blocked'] ? 
                    'Autoplay mungkin diblokir. Klik manual untuk mengaktifkan.' :
                    'Autoplay kemungkinan akan berfungsi.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal test autoplay: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload custom music file
     */
    public function uploadCustomMusic(Request $request)
    {
        try {
            $request->validate([
                'music_file' => 'required|file|mimes:mp3,wav,ogg|max:10240' // 10MB max
            ]);

            $file = $request->file('music_file');
            $filename = 'custom-music-' . time() . '.' . $file->getClientOriginalExtension();
            
            // Store in public/audio directory
            $path = $file->storeAs('audio', $filename, 'public');
            
            // Save path to session
            Session::put('custom_music_path', $path);
            
            return response()->json([
                'success' => true,
                'message' => '🎵 Musik custom berhasil diupload!',
                'file_path' => asset('storage/' . $path),
                'file_name' => $file->getClientOriginalName()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload musik: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update scheduled music setting
     */
    public function updateScheduledMusic(Request $request)
    {
        try {
            $request->validate([
                'scheduled_music' => 'boolean'
            ]);

            $scheduledMusic = $request->boolean('scheduled_music');
            Session::put('scheduled_music', $scheduledMusic);
            
            $message = $scheduledMusic ? 
                '🕰️ Musik terjadwal diaktifkan - akan otomatis diputar setiap jam 8 pagi' : 
                '🕰️ Musik terjadwal dinonaktifkan';
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'scheduled_music' => $scheduledMusic
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update scheduled music times
     */
    public function updateScheduledTimes(Request $request)
    {
        try {
            $request->validate([
                'scheduled_times' => 'required|string'
            ]);

            $times = $request->input('scheduled_times');
            Session::put('scheduled_times', $times);
            
            // Convert times to readable format
            $timeArray = explode(',', $times);
            $timeText = [];
            
            foreach ($timeArray as $time) {
                switch ($time) {
                    case '8':
                        $timeText[] = '08:00 (Pagi)';
                        break;
                    case '12':
                        $timeText[] = '12:00 (Siang)';
                        break;
                    case '16':
                        $timeText[] = '16:00 (Sore)';
                        break;
                    case '20':
                        $timeText[] = '20:00 (Malam)';
                        break;
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => '⏰ Waktu musik terjadwal: ' . implode(', ', $timeText),
                'scheduled_times' => $times
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
