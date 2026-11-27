<?php

namespace App\Http\Controllers;

use App\Models\OfficeEvent;
use App\Models\OfficeImage;
use Database\Seeders\OfficeImageSeeder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OfficeImageController extends Controller
{
    public function index(Request $request)
    {
        $perPage = max(1, min(100, (int) $request->input('per_page', 24)));
        $categoryCounts = [];
        $totalCount = 0;
        $events = collect();

        try {
            if (! $this->ensureTableExists()) {
                $images = new LengthAwarePaginator([], 0, $perPage);
                $categories = OfficeImage::CATEGORIES;
                return view('office_images.index', compact('images', 'categories', 'categoryCounts', 'totalCount', 'events'))
                    ->with('warning', 'The office_images database table has not been migrated yet. Please run: php artisan migrate');
            }

            if (Schema::hasTable('office_events')) {
                $events = OfficeEvent::with('images')->withCount('images')->ordered()->get();
            }

            // Real-time category counts
            $counts = OfficeImage::selectRaw('category, count(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray();
            $categoryCounts = $counts;
            $totalCount = (int) OfficeImage::count();

            $query = OfficeImage::with('event');

            if ($request->filled('category')) {
                $query->where('category', $request->input('category'));
            }

            if ($request->filled('status')) {
                if ($request->input('status') === 'published') {
                    $query->where('is_published', true);
                } elseif ($request->input('status') === 'draft') {
                    $query->where('is_published', false);
                }
            }

            $images = $query->ordered()->paginate($perPage)->withQueryString();
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@index error: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            $images = new LengthAwarePaginator([], 0, $perPage);
        }

        $categories = OfficeImage::CATEGORIES;

        return view('office_images.index', compact('images', 'categories', 'categoryCounts', 'totalCount', 'events'));
    }

    public function show(OfficeImage $officeImage)
    {
        return redirect()->route('office-images.edit', $officeImage);
    }

    public function create(Request $request)
    {
        $this->ensureTableExists();
        $categories = OfficeImage::CATEGORIES;
        $events = Schema::hasTable('office_events') ? OfficeEvent::ordered()->get() : collect();
        $selectedEventId = $request->integer('event_id') ?: null;

        return view('office_images.create', compact('categories', 'events', 'selectedEventId'));
    }

    public function store(Request $request)
    {
        $isAjax = $request->expectsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest';

        try {
            // Check if request payload exceeded post_max_size
            if (empty($request->all()) && empty($request->allFiles()) && (int) $request->header('CONTENT_LENGTH') > 0) {
                $msg = 'The total upload payload exceeds the server post_max_size limit in php.ini. Please upload fewer or smaller files at once.';
                if ($isAjax) {
                    return response()->json(['success' => false, 'error' => $msg], 413);
                }
                return back()->withInput()->withErrors(['error' => $msg]);
            }

            if (! $this->ensureTableExists()) {
                $msg = 'The office_images database table does not exist. Please run "php artisan migrate" on the server.';
                if ($isAjax) {
                    return response()->json(['success' => false, 'error' => $msg], 500);
                }
                return back()->withInput()->withErrors(['error' => $msg]);
            }

            $request->validate([
                'category' => ['required', 'string', Rule::in(OfficeImage::CATEGORIES)],
                'office_event_id' => 'nullable|integer|exists:office_events,id',
                'create_event' => 'nullable|boolean',
                'event_title' => 'nullable|string|max:255',
                'event_date' => 'nullable|date',
                'title' => 'nullable|string|max:255',
                'caption' => 'nullable|string|max:1000',
                'alt_text' => 'nullable|string|max:255',
                'order' => 'nullable|integer',
                'is_featured' => 'nullable|boolean',
                'is_published' => 'nullable|boolean',
                'images' => 'nullable|array|max:30',
                'images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,gif|max:15360',
                'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,gif|max:15360',
                'manual_path' => 'nullable|string|max:255',
            ]);

            $category = $request->input('category');
            $order = (int) ($request->input('order') ?? 0);
            $isFeatured = $request->boolean('is_featured');
            $isPublished = $request->has('is_published') ? $request->boolean('is_published') : true;

            $event = null;
            if (Schema::hasTable('office_events')) {
                if ($request->filled('office_event_id')) {
                    $event = OfficeEvent::find($request->integer('office_event_id'));
                } elseif ($request->boolean('create_event') || $request->filled('event_date')) {
                    $eventTitle = trim((string) ($request->input('event_title') ?: $request->input('title')));
                    if ($eventTitle === '') {
                        $eventTitle = $category . ' - ' . ($request->input('event_date') ?: now()->format('M d, Y'));
                    }
                    $event = OfficeEvent::create([
                        'title' => $eventTitle,
                        'category' => $category,
                        'event_date' => $request->input('event_date') ?: null,
                        'description' => $request->input('caption'),
                        'order' => $order,
                        'is_featured' => $isFeatured,
                        'is_published' => $isPublished,
                    ]);
                }
            }

            $uploadedCount = 0;
            $failedFiles = [];
            $savedRecords = [];
            $newlyStoredPaths = [];

            // 1. Multiple images upload support
            if ($request->hasFile('images')) {
                $files = $request->file('images');
                if (! is_array($files)) {
                    $files = [$files];
                }

                $totalFiles = count($files);
                $baseTitle = $request->input('title');

                foreach ($files as $idx => $file) {
                    if (! $file || ! $file->isValid()) {
                        $failedFiles[] = [
                            'name' => $file ? $file->getClientOriginalName() : 'Unknown file',
                            'error' => $file ? $file->getErrorMessage() : 'Invalid upload',
                        ];
                        continue;
                    }

                    $path = null;
                    try {
                        $path = $this->storeUploadedFile($file);
                        $newlyStoredPaths[] = $path;
                        $origName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

                        // If user entered a title, distinguish subsequent files nicely (#2, #3...)
                        if (! empty($baseTitle)) {
                            $itemTitle = ($totalFiles > 1 && $idx > 0) ? "{$baseTitle} #" . ($idx + 1) : $baseTitle;
                        } else {
                            $itemTitle = ucwords(str_replace(['-', '_'], ' ', $origName));
                        }

                        $itemAlt = $request->filled('alt_text')
                            ? $request->input('alt_text')
                            : "{$itemTitle} - Backend Coders India Kanpur";

                        $record = DB::transaction(function () use ($event, $itemTitle, $request, $itemAlt, $path, $category, &$order, $isFeatured, $isPublished) {
                            return OfficeImage::create([
                                'office_event_id' => $event?->id,
                                'title' => $itemTitle,
                                'caption' => $request->input('caption'),
                                'alt_text' => $itemAlt,
                                'image_path' => $path,
                                'category' => $event ? $event->category : $category,
                                'order' => $order++,
                                'is_featured' => $isFeatured,
                                'is_published' => $isPublished,
                            ]);
                        });

                        $savedRecords[] = [
                            'id' => $record->id,
                            'office_event_id' => $record->office_event_id,
                            'title' => $record->title,
                            'image_path' => $record->image_path,
                            'image_url' => $record->image_url,
                        ];

                        $uploadedCount++;
                    } catch (\Throwable $fileErr) {
                        if ($path) {
                            $this->deleteStoredFile($path);
                        }
                        Log::error("Failed saving individual office gallery file {$file->getClientOriginalName()}: " . $fileErr->getMessage());
                        $failedFiles[] = [
                            'name' => $file->getClientOriginalName(),
                            'error' => $fileErr->getMessage(),
                        ];
                    }
                }

                if ($isAjax) {
                    return response()->json([
                        'success' => $uploadedCount > 0,
                        'event_id' => $event?->id,
                        'uploaded' => $uploadedCount,
                        'failed' => count($failedFiles),
                        'failed_files' => $failedFiles,
                        'data' => $savedRecords,
                        'message' => "{$uploadedCount} of {$totalFiles} image(s) processed and saved.",
                    ]);
                }

                if ($uploadedCount > 0) {
                    $msg = "{$uploadedCount} office image(s) uploaded and saved successfully.";
                    if (! empty($failedFiles)) {
                        $names = implode(', ', array_column($failedFiles, 'name'));
                        $msg .= " (Note: {$names} could not be saved).";
                    }
                    if ($event) {
                        return redirect()->route('office-images.events.edit', $event)->with('success', $msg);
                    }
                    return redirect()->route('office-images.index')->with('success', $msg);
                }

                if (! empty($failedFiles)) {
                    return back()->withInput()->withErrors(['error' => 'None of the uploaded files could be saved: ' . implode('; ', array_column($failedFiles, 'error'))]);
                }
            }

            // 2. Single image upload support
            $imagePath = null;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $imagePath = $this->storeUploadedFile($request->file('image'));
            } elseif ($request->filled('manual_path')) {
                $imagePath = trim($request->input('manual_path'));
            }

            if (! $imagePath) {
                if ($isAjax) {
                    return response()->json(['success' => false, 'error' => 'Please select an image file to upload or provide an image path.'], 422);
                }
                return back()->withInput()->withErrors(['image' => 'Please select an image file to upload or provide an image path.']);
            }

            $singleTitle = $request->filled('title')
                ? $request->input('title')
                : ($request->hasFile('image') ? ucwords(str_replace(['-', '_'], ' ', pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME))) : 'Backend Coders India Workplace');

            $singleRecord = OfficeImage::create([
                'title' => $singleTitle,
                'caption' => $request->input('caption'),
                'alt_text' => $request->filled('alt_text') ? $request->input('alt_text') : "{$singleTitle} - Backend Coders India Kanpur",
                'image_path' => $imagePath,
                'category' => $category,
                'order' => $order,
                'is_featured' => $isFeatured,
                'is_published' => $isPublished,
            ]);

            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'uploaded' => 1,
                    'data' => [[
                        'id' => $singleRecord->id,
                        'title' => $singleRecord->title,
                        'image_path' => $singleRecord->image_path,
                        'image_url' => $singleRecord->image_url,
                    ]],
                    'message' => 'Office gallery image added successfully.',
                ]);
            }

            return redirect()->route('office-images.index')->with('success', 'Office gallery image added successfully.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'errors' => $ve->errors(),
                    'message' => 'Validation failed.',
                ], 422);
            }
            throw $ve;
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to save office image in database: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withInput()->withErrors(['error' => 'Failed to save office image in database: ' . $e->getMessage()]);
        }
    }

    public function edit(OfficeImage $officeImage)
    {
        $categories = OfficeImage::CATEGORIES;
        return view('office_images.edit', compact('officeImage', 'categories'));
    }

    public function update(Request $request, OfficeImage $officeImage)
    {
        try {
            if (! $this->ensureTableExists()) {
                return back()->withInput()->withErrors(['error' => 'The office_images database table does not exist. Please run "php artisan migrate" on the server.']);
            }

            $request->validate([
                'category' => ['required', 'string', Rule::in(OfficeImage::CATEGORIES)],
                'title' => 'nullable|string|max:255',
                'caption' => 'nullable|string|max:1000',
                'alt_text' => 'nullable|string|max:255',
                'order' => 'nullable|integer',
                'is_featured' => 'nullable|boolean',
                'is_published' => 'nullable|boolean',
                'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,gif|max:10240',
                'manual_path' => 'nullable|string|max:255',
            ]);

            $data = [
                'title' => $request->input('title'),
                'caption' => $request->input('caption'),
                'alt_text' => $request->input('alt_text'),
                'category' => $request->input('category'),
                'order' => (int) ($request->input('order') ?? 0),
                'is_featured' => $request->boolean('is_featured'),
                'is_published' => $request->boolean('is_published'),
            ];

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $this->deleteStoredFile($officeImage->image_path);
                $data['image_path'] = $this->storeUploadedFile($request->file('image'));
            } elseif ($request->filled('manual_path')) {
                $data['image_path'] = trim($request->input('manual_path'));
            }

            $officeImage->update($data);

            return redirect()->route('office-images.index')->with('success', 'Office image updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            throw $ve;
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@update error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update office image: ' . $e->getMessage()]);
        }
    }

    public function destroy(OfficeImage $officeImage)
    {
        try {
            $eventId = $officeImage->office_event_id;
            $this->deleteStoredFile($officeImage->image_path);
            $officeImage->delete();

            if ($eventId && str_contains((string) url()->previous(), '/office-images/events/')) {
                return redirect()->route('office-images.events.edit', $eventId)->with('success', 'Image removed from event successfully.');
            }

            return redirect()->route('office-images.index')->with('success', 'Office image deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@destroy error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete office image: ' . $e->getMessage()]);
        }
    }

    public function editEvent(OfficeEvent $officeEvent)
    {
        $officeEvent->load('images');
        $categories = OfficeImage::CATEGORIES;

        return view('office_images.edit_event', compact('officeEvent', 'categories'));
    }

    public function updateEvent(Request $request, OfficeEvent $officeEvent)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['required', 'string', Rule::in(OfficeImage::CATEGORIES)],
            'event_date' => 'nullable|date',
            'description' => 'nullable|string|max:2000',
            'order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        try {
            DB::transaction(function () use ($officeEvent, $validated, $request) {
                $officeEvent->update([
                    'title' => $validated['title'],
                    'category' => $validated['category'],
                    'event_date' => $validated['event_date'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'order' => (int) ($validated['order'] ?? 0),
                    'is_featured' => $request->boolean('is_featured'),
                    'is_published' => $request->has('is_published') ? $request->boolean('is_published') : true,
                ]);

                // Keep child images' category in sync with their parent event
                $officeEvent->images()->update([
                    'category' => $validated['category'],
                ]);
            });

            return redirect()->route('office-images.events.edit', $officeEvent)->with('success', 'Event details updated successfully.');
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@updateEvent error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update event: ' . $e->getMessage()]);
        }
    }

    public function addEventImages(Request $request, OfficeEvent $officeEvent)
    {
        $nextOrder = ($officeEvent->images()->max('order') ?? -1) + 1;

        $request->merge([
            'office_event_id' => $officeEvent->id,
            'category' => $officeEvent->category,
            'order' => $request->input('order', $nextOrder),
        ]);

        return $this->store($request);
    }

    public function destroyEvent(OfficeEvent $officeEvent)
    {
        try {
            $officeEvent->load('images');

            DB::transaction(function () use ($officeEvent) {
                foreach ($officeEvent->images as $img) {
                    $this->deleteStoredFile($img->image_path);
                    $img->delete();
                }

                $officeEvent->delete();
            });

            return redirect()->route('office-images.index')->with('success', 'Event and all its associated images deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@destroyEvent error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete event: ' . $e->getMessage()]);
        }
    }

    public function toggle(OfficeImage $officeImage, string $field)
    {
        try {
            if (in_array($field, ['is_published', 'is_featured'], true)) {
                $officeImage->update([$field => ! $officeImage->$field]);
                return back()->with('success', 'Status updated successfully.');
            }

            return back();
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@toggle error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update status: ' . $e->getMessage()]);
        }
    }

    public function seedDefaults()
    {
        try {
            if (! $this->ensureTableExists()) {
                return back()->withErrors(['error' => 'Database table office_images could not be created. Please run php artisan migrate.']);
            }

            (new OfficeImageSeeder())->run();

            return redirect()->route('office-images.index')->with('success', 'Default office gallery images seeded successfully.');
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@seedDefaults error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to seed default office images: ' . $e->getMessage()]);
        }
    }

    protected function ensureTableExists(): bool
    {
        try {
            if (! Schema::hasTable('office_images')) {
                Artisan::call('migrate', [
                    '--path' => 'database/migrations/2026_11_17_100000_create_office_images_table.php',
                    '--force' => true,
                ]);
            }

            if (! Schema::hasTable('office_events') || ! Schema::hasColumn('office_images', 'office_event_id')) {
                Artisan::call('migrate', [
                    '--path' => 'database/migrations/2026_11_27_000000_create_office_events_table.php',
                    '--force' => true,
                ]);
            }

            return Schema::hasTable('office_images');
        } catch (\Throwable $e) {
            Log::error('Auto-migration for office_images/office_events failed: ' . $e->getMessage());
            return false;
        }
    }

    public function serveFile(string $path)
    {
        $cleanPath = ltrim($path, '/');
        $base = basename($cleanPath);

        // 1. Check in storage/app/public/ disk
        if (Storage::disk('public')->exists($cleanPath)) {
            $fullPath = Storage::disk('public')->path($cleanPath);
            $mime = File::mimeType($fullPath) ?: 'image/jpeg';
            return response()->file($fullPath, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        // 2. Check in storage/app/public/office_gallery/
        if (Storage::disk('public')->exists('office_gallery/' . $base)) {
            $fullPath = Storage::disk('public')->path('office_gallery/' . $base);
            $mime = File::mimeType($fullPath) ?: 'image/jpeg';
            return response()->file($fullPath, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        // 3. Direct check in storage_path filesystem
        $storageDirect = storage_path('app/public/office_gallery/' . $base);
        if (file_exists($storageDirect)) {
            $mime = File::mimeType($storageDirect) ?: 'image/jpeg';
            return response()->file($storageDirect, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        // 4. Check in public/assets/Office/
        if (file_exists(public_path('assets/Office/' . $base))) {
            return response()->file(public_path('assets/Office/' . $base));
        }

        // 5. Check in public/assets/images/
        if (file_exists(public_path('assets/images/' . $base))) {
            return response()->file(public_path('assets/images/' . $base));
        }

        // 6. Professional fallback image
        if (file_exists(public_path('assets/images/office.jpg'))) {
            return response()->file(public_path('assets/images/office.jpg'), [
                'Content-Type' => 'image/jpeg',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        abort(404);
    }

    protected function storeUploadedFile($file): string
    {
        $guessed = null;
        try {
            $guessed = $file->guessExtension();
        } catch (\Throwable $e) {
            // Fallback to client extension if finfo/mime guessing is unavailable
        }

        $extension = strtolower($guessed ?: $file->getClientOriginalExtension() ?: 'webp');
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'], true)) {
            $extension = 'jpg';
        }

        $filename = 'office_' . time() . '_' . Str::random(10) . '.' . $extension;

        $publicDir = public_path('assets/Office');
        $storageDir = storage_path('app/public/office_gallery');

        // Ensure directories exist with proper write permissions
        if (! is_dir($publicDir)) {
            @mkdir($publicDir, 0755, true);
        }
        if (! is_dir($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $publicTarget = $publicDir . DIRECTORY_SEPARATOR . $filename;
        $storageTarget = $storageDir . DIRECTORY_SEPARATOR . $filename;
        $savedToPublic = false;
        $savedToStorage = false;

        $realPath = null;
        try {
            $realPath = $file->getRealPath();
        } catch (\Throwable $e) {
            //
        }

        // 1. Try copying to public/assets/Office
        if ($realPath && file_exists($realPath)) {
            try {
                if (@copy($realPath, $publicTarget)) {
                    $savedToPublic = true;
                }
            } catch (\Throwable $e) {
                Log::warning("Copy to {$publicTarget} failed: " . $e->getMessage());
            }
        }

        // 2. Try copying to storage/app/public/office_gallery
        if ($realPath && file_exists($realPath)) {
            try {
                if (@copy($realPath, $storageTarget)) {
                    $savedToStorage = true;
                }
            } catch (\Throwable $e) {
                Log::warning("Copy to {$storageTarget} failed: " . $e->getMessage());
            }
        }

        // 3. Try standard Laravel storage if not yet in storage
        if (! $savedToStorage) {
            try {
                $stored = $file->storeAs('office_gallery', $filename, 'public');
                if ($stored && Storage::disk('public')->exists($stored)) {
                    $savedToStorage = true;
                }
            } catch (\Throwable $e) {
                Log::warning("Storage disk storeAs failed: " . $e->getMessage());
            }
        }

        // 4. Sync between directories if one succeeded and the other didn't
        if ($savedToStorage && ! $savedToPublic && file_exists($storageTarget)) {
            if (@copy($storageTarget, $publicTarget)) {
                $savedToPublic = true;
            }
        } elseif ($savedToPublic && ! $savedToStorage && file_exists($publicTarget)) {
            if (@copy($publicTarget, $storageTarget)) {
                $savedToStorage = true;
            }
        }

        // 5. Final fallback: $file->move
        if (! $savedToPublic && ! $savedToStorage) {
            try {
                $file->move($publicDir, $filename);
                $savedToPublic = true;
            } catch (\Throwable $e) {
                Log::error("All storage mechanisms failed for office image: " . $e->getMessage());
                throw new \RuntimeException('Unable to write uploaded image to disk: ' . $e->getMessage());
            }
        }

        // Return most direct public path if physically present
        if ($savedToPublic && file_exists($publicTarget)) {
            return 'assets/Office/' . $filename;
        }

        return 'office_gallery/' . $filename;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'assets/')) {
            if (str_starts_with($path, 'assets/Office/office_') && file_exists(public_path($path))) {
                @unlink(public_path($path));
            }
            return;
        }

        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            } elseif (file_exists(public_path('storage/' . $path))) {
                @unlink(public_path('storage/' . $path));
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to delete stored file: ' . $path . ' - ' . $e->getMessage());
        }
    }
}
