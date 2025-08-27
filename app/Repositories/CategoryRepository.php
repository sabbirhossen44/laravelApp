<?php

namespace App\Repositories;

use App\Http\Requests\CategoryRequest;
use Arafat\LaravelRepository\Repository;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryRepository extends Repository
{
    /**
     * base method
     *
     * @method model()
     */
    public static function model()
    {
        return Category::class;
    }

    public static function storeByRequest(CategoryRequest $request): Category
    {
        $thumbnail = null;
        if ($request->hasFile('image')) {
            $thumbnail = MediaRepository::storeByRequest($request->image, 'categories', 'thumbnail', 'image');
        }

        return self::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'media_id' => $thumbnail ? $thumbnail->id : null,
        ]);
    }

    public static function updateByRequest(CategoryRequest $request, Category $category): Category
    {
        $thumbnail = $category->media;
        // if ($request->hasFile('image')) {
        //     $thumbnail = MediaRepository::updateByRequest($request->image, 'categories', 'thumbnail', $thumbnail);
        // }
        if ($request->hasFile('image')) {
            if ($thumbnail) {
                $thumbnail = MediaRepository::updateByRequest($request->image, 'categories', 'thumbnail', $thumbnail);
            } else {
                $thumbnail = MediaRepository::storeByRequest($request->image, 'categories', 'thumbnail', 'image');
            }
        }

        $category->update([
            'name'     => $request->name,
            'slug'     => $request->slug,
            'media_id' => $thumbnail?->id,
        ]);
        return $category;
    }
}
