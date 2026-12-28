<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogPostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $firstImage = null;
        if (is_string($this->content) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $this->content, $matches)) {
            $firstImage = $matches[1];
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'meta_title' => $this->meta_title,
            'slug' => $this->slug,
            'view_name' => $this->view_name,
            'excerpt' => $this->excerpt,
            'content' => $this->when($request->is('api/v2/blog-posts/*', 'api/v1/blog-posts/*'), $this->content),
            'image_url' => $this->image_url,
            'thumb_url' => $this->thumb_url,
            'first_image' => $firstImage,
            'image_alt' => $this->image_alt,
            'featured' => $this->featured,
            'views_count' => $this->views_count,
            'source' => $this->source,
            'source_name' => $this->source_name,
            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'blog_category' => $this->whenLoaded('blog_category', fn () => [
                'id' => $this->blog_category->id,
                'title' => $this->blog_category->title,
                'slug' => $this->blog_category->slug,
            ]),
            'blog_categories' => $this->whenLoaded('blog_categories', fn () => $this->blog_categories->map(fn ($cat) => [
                'id' => $cat->id,
                'title' => $cat->title,
                'slug' => $cat->slug,
            ])),
            'author' => $this->whenLoaded('author', fn () => [
                'id' => $this->author->id,
                'name' => $this->author->name,
            ]),
        ];
    }
}
