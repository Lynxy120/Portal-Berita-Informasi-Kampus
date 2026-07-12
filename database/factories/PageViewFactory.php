<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\PageView;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageView>
 */
class PageViewFactory extends Factory
{
    protected $model = PageView::class;

    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'user_id' => null,
            'ip_address' => $this->faker->ipv4(),
        ];
    }
}
