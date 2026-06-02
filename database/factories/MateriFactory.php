<?php

namespace Database\Factories;

use App\Models\Materi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MateriFactory extends Factory
{
    protected $model = Materi::class;

    private static $categories = [
        'Matematika', 'Sains', 'Bahasa', 'Teknologi', 'Bisnis', 'Seni',
    ];

    private static $emojiMap = [
        'Matematika' => ['🧮', '📐', '📊', '🔢'],
        'Sains'      => ['🔬', '⚗️', '🌍', '🧬'],
        'Bahasa'     => ['📖', '🌎', '✍️', '🗣️'],
        'Teknologi'  => ['💻', '🤖', '🌐', '⚙️'],
        'Bisnis'     => ['💼', '📈', '💰', '🏢'],
        'Seni'       => ['🎨', '🎵', '📸', '🎭'],
    ];

    public function definition(): array
    {
        $category = fake()->randomElement(self::$categories);
        $emojis   = self::$emojiMap[$category];

        $name = fake()->unique()->randomElement([
            'Aljabar Linear', 'Kalkulus', 'Fisika Dasar', 'Kimia Organik',
            'Biologi Molekuler', 'Bahasa Inggris', 'Bahasa Jepang',
            'Pemrograman Python', 'Machine Learning', 'Web Development',
            'Pemasaran Digital', 'Kewirausahaan', 'Desain Grafis',
            'Fotografi', 'Statistika', 'Termodinamika',
            'Struktur Data', 'Jaringan Komputer', 'Manajemen Keuangan',
            'Penulisan Kreatif',
        ]);

        return [
            'slug'        => Str::slug($name),
            'name'        => $name,
            'emoji'       => fake()->randomElement($emojis),
            'category'    => $category,
            'intro'       => fake()->sentence(12),
            'description' => fake()->paragraphs(fake()->numberBetween(2, 4), true),
            'fun_facts'   => fake()->randomElements([
                fake()->sentence(8),
                fake()->sentence(8),
                fake()->sentence(8),
                fake()->sentence(8),
                fake()->sentence(8),
            ], fake()->numberBetween(2, 4)),
            'topics'      => fake()->randomElements([
                fake()->words(3, true),
                fake()->words(3, true),
                fake()->words(3, true),
                fake()->words(3, true),
                fake()->words(3, true),
                fake()->words(3, true),
            ], fake()->numberBetween(3, 6)),
        ];
    }

    public function withSlug(): static
    {
        return $this->state(fn (array $attrs) => [
            'slug' => Str::slug($attrs['name']),
        ]);
    }
}
