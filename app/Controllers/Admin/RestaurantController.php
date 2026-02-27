<?php

namespace App\Controllers\Admin;

use Core\Auth;
use Core\Response;
use Components\Db\DB;

class RestaurantController
{
    private function getDb()
    {
        return DB::connection();
    }

    /**
     * لیست رستوران‌های کاربر
     */
    public function index(): void
    {
        $db = $this->getDb();
        $restaurants = $db->query(
            "SELECT r.*, mf.file_url AS logo_url
             FROM restaurants r
             LEFT JOIN media_files mf ON r.logo_id = mf.id
             WHERE r.owner_id = ?
             ORDER BY r.created_at DESC",
            [Auth::id()]
        );

        Response::render('admin.restaurants.index', [
            'pageTitle'   => 'رستوران‌ها',
            'restaurants' => $restaurants,
        ]);
    }

    /**
     * فرم ایجاد رستوران
     */
    public function create(): void
    {
        Response::render('admin.restaurants.create', [
            'pageTitle' => 'رستوران جدید',
        ]);
    }

    /**
     * ذخیره رستوران جدید
     */
    public function store(): void
    {
        if (!verify_csrf()) {
            flash('توکن امنیتی نامعتبر', 'danger');
            redirect(url('admin/restaurants/create'));
        }

        $db   = $this->getDb();
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');

        if (empty($name)) {
            flash('نام رستوران الزامی است', 'danger');
            redirect(url('admin/restaurants/create'));
        }

        if (empty($slug)) {
            $slug = $this->generateSlug($name);
        }
        $slug = $this->sanitizeSlug($slug);

        $existing = $db->findBy('restaurants', ['slug' => $slug]);
        if ($existing) {
            $slug .= '-' . time();
        }

        $logoId  = !empty($_POST['logo_id'])  ? (int) $_POST['logo_id']  : null;
        $coverId = !empty($_POST['cover_id']) ? (int) $_POST['cover_id'] : null;

        // ═══ Social Links ═══
        $socialLinks = $this->parseSocialLinks();

        // ═══ Lat/Lng ═══
        $latLng = $this->parseLatLng();

        $db->insert('restaurants', [
            'owner_id'     => Auth::id(),
            'name'         => $name,
            'slogan'       => trim($_POST['slogan'] ?? '') ?: null,
            'slug'         => $slug,
            'description'  => trim($_POST['description'] ?? ''),
            'phone'        => trim($_POST['phone'] ?? ''),
            'city'         => trim($_POST['city'] ?? ''),
            'address'      => trim($_POST['address'] ?? ''),
            'lat'          => $latLng['lat'],
            'lng'          => $latLng['lng'],
            'currency'     => trim($_POST['currency'] ?? 'تومان'),
            'logo_id'      => $logoId,
            'cover_id'     => $coverId,
            'social_links' => !empty($socialLinks) ? json_encode($socialLinks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'settings'     => json_encode([], JSON_UNESCAPED_UNICODE),
            'is_active'    => 1,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        flash('رستوران «' . e($name) . '» ایجاد شد', 'success');
        redirect(url('admin/restaurants'));
    }

    /**
     * فرم ویرایش رستوران
     */
    public function edit(string $id): void
    {
        $db = $this->getDb();
        $restaurant = $db->findBy('restaurants', [
            'id'       => (int) $id,
            'owner_id' => Auth::id(),
        ]);

        if (!$restaurant) abort(404);

        $logo = null;
        if ($restaurant->logo_id) {
            $logo = $db->findBy('media_files', ['id' => (int) $restaurant->logo_id]);
        }

        $cover = null;
        if (!empty($restaurant->cover_id)) {
            $cover = $db->findBy('media_files', ['id' => (int) $restaurant->cover_id]);
        }

        // پارس social_links
        $socialLinks = json_decode($restaurant->social_links ?? '{}', true) ?: [];

        Response::render('admin.restaurants.edit', [
            'pageTitle'   => 'ویرایش — ' . $restaurant->name,
            'restaurant'  => $restaurant,
            'logo'        => $logo,
            'cover'       => $cover,
            'socialLinks' => $socialLinks,
        ]);
    }

    /**
     * بروزرسانی رستوران
     */
    public function update(string $id): void
    {
        if (!verify_csrf()) {
            flash('توکن امنیتی نامعتبر', 'danger');
            redirect(url("admin/restaurants/{$id}/edit"));
        }

        $db = $this->getDb();
        $restaurant = $db->findBy('restaurants', [
            'id'       => (int) $id,
            'owner_id' => Auth::id(),
        ]);

        if (!$restaurant) abort(404);

        $name = trim($_POST['name'] ?? '');
        if (empty($name)) {
            flash('نام رستوران الزامی است', 'danger');
            redirect(url("admin/restaurants/{$id}/edit"));
        }

        $slug = trim($_POST['slug'] ?? $restaurant->slug);
        $slug = $this->sanitizeSlug($slug);

        if ($slug !== $restaurant->slug) {
            $existing = $db->findBy('restaurants', ['slug' => $slug]);
            if ($existing && (int)$existing->id !== (int)$id) {
                $slug .= '-' . time();
            }
        }

        // logo_id
        if (isset($_POST['remove_logo']) && $_POST['remove_logo'] === '1') {
            $logoId = null;
        } elseif (!empty($_POST['logo_id'])) {
            $logoId = (int) $_POST['logo_id'];
        } else {
            $logoId = $restaurant->logo_id;
        }

        // cover_id
        if (isset($_POST['remove_cover']) && $_POST['remove_cover'] === '1') {
            $coverId = null;
        } elseif (!empty($_POST['cover_id'])) {
            $coverId = (int) $_POST['cover_id'];
        } else {
            $coverId = $restaurant->cover_id ?? null;
        }

        // ═══ Social Links ═══
        $socialLinks = $this->parseSocialLinks();

        // ═══ Lat/Lng ═══
        $latLng = $this->parseLatLng();

        $db->update('restaurants', [
            'name'         => $name,
            'slogan'       => trim($_POST['slogan'] ?? '') ?: null,
            'slug'         => $slug,
            'description'  => trim($_POST['description'] ?? ''),
            'phone'        => trim($_POST['phone'] ?? ''),
            'city'         => trim($_POST['city'] ?? ''),
            'address'      => trim($_POST['address'] ?? ''),
            'lat'          => $latLng['lat'],
            'lng'          => $latLng['lng'],
            'currency'     => trim($_POST['currency'] ?? 'تومان'),
            'logo_id'      => $logoId,
            'cover_id'     => $coverId,
            'social_links' => !empty($socialLinks) ? json_encode($socialLinks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'updated_at'   => now(),
        ], ['id' => (int) $id]);

        flash('اطلاعات رستوران بروزرسانی شد', 'success');
        redirect(url("admin/restaurants/{$id}/edit"));
    }

    // ─── Helpers ───

    private function parseSocialLinks(): array
    {
        $links = [];
        $fields = ['instagram', 'telegram', 'whatsapp', 'website'];
        foreach ($fields as $field) {
            $val = trim($_POST["social_{$field}"] ?? '');
            if ($val !== '') {
                $links[$field] = $val;
            }
        }
        return $links;
    }

    private function parseLatLng(): array
    {
        $coords = trim($_POST['coordinates'] ?? '');
        $lat = null;
        $lng = null;

        if ($coords !== '') {
            $parts = array_map('trim', explode(',', $coords));
            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                $lat = (float) $parts[0];
                $lng = (float) $parts[1];
            }
        }

        return ['lat' => $lat, 'lng' => $lng];
    }

    private function generateSlug(string $name): string
    {
        $slug = mb_strtolower($name);
        $slug = preg_replace('/[^\p{L}\p{N}\s\-]/u', '', $slug);
        $slug = preg_replace('/[\s\-]+/', '-', $slug);
        $slug = trim($slug, '-');

        if (empty($slug) || !preg_match('/[a-z]/', $slug)) {
            $slug = 'restaurant-' . time();
        }

        return $slug;
    }

    private function sanitizeSlug(string $slug): string
    {
        $slug = mb_strtolower($slug);
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-') ?: 'restaurant-' . time();
    }
}