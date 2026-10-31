<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsData = [
            [
                'date' => '2010-08-26',
                'text' => 'Читайте новый пост <a href="http://www.a-potap.ru/post/29">Утренняя рыбалка</a>',
                'text_en' => '',
            ],
            [
                'date' => '2010-09-05',
                'text' => 'Читайте новый пост <a href="http://www.a-potap.ru/post/30">Экстремальные прогулки</a>',
                'text_en' => '',
            ],
            [
                'date' => '2011-12-12',
                'text' => 'Читайте новый пост <a href="http://a-potap.ru/post/40">Флоренция. Случай на экскурсии.</a>',
                'text_en' => 'New text: <a href="http://a-potap.ru/en/post/40">Florence. The second part. Case on excursion.</a>',
            ],
            [
                'date' => '2012-07-21',
                'text' => 'Читайте новый пост <a href="http://a-potap.ru/post/42">Работа. Мартышки – телепаты.</a>',
                'text_en' => 'New text: <a href="http://a-potap.ru/en/post/42">Work. Monkeys are telepathic.</a>',
            ],
            [
                'date' => '2015-05-16',
                'text' => 'Читайте новый пост <a href="http://a-potap.ru/post/45">Урал 2015. Златоуст.</a>',
                'text_en' => '',
            ],
            [
                'date' => '2017-06-30',
                'text' => 'Читайте новый пост <a href="http://a-potap.ru/post/47">Урал. Оленьи Ручьи</a>',
                'text_en' => '',
            ],
            [
                'date' => '2018-03-22',
                'text' => 'Читайте новый пост <a href="http://a-potap.ru/post/48">Работа. Хомяк — супер герой.</a>',
                'text_en' => 'New text. <a href="http://a-potap.ru/en/post/48">The hamster is a superhero</a>.',
            ],
            [
                'date' => '2019-09-24',
                'text' => 'Наконец то выложил свои видео :-) <a href="http://a-potap.ru/video">Тыц</a>',
                'text_en' => 'Finally I posted my videos :-) <a href="http://a-potap.ru/en/video">video</a>',
            ],
            [
                'date' => '2019-09-26',
                'text' => 'Ура! Теперь мой сайт доступен на английском языке. Буду потихоньку переводить статьи в блоге.',
                'text_en' => 'My site is now available in English. More blog articles will be translated into English in the future.',
            ],
            [
                'date' => '2023-08-15',
                'text' => 'После многих лет работы на Yii, я перевёл блог на фреймворк Laravel',
                'text_en' => 'Finally, I changed blog framework from Yii2 to Laravel.',
            ],
            [
                'date' => '2024-01-05',
                'text' => 'Добавил на сайт поддержку GraphQL API. И выложил <a href="https://react.a-potap.ru" target="_blank">React</a> версию сайта.',
                'text_en' => 'Added support for GraphQL API to the site. And released a <a href="https://react.a-potap.ru" target="_blank">React</a> version.',
            ],
            [
                'date' => '2024-12-31',
                'text' => 'Добавил фотки в альбом <a href="https://a-potap.ru/photo/shri-lanka">Шри-Ланка 2023</a>',
                'text_en' => 'Add new album <a href="https://a-potap.ru/photo/shri-lanka">Shri-Lanka 2023</a>',
            ],
        ];

        foreach ($newsData as $news) {
            News::create($news);
        }
    }
}
