<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogData = $this->getBlogData();

        foreach ($blogData as $blog) {
            Blog::create($blog);
        }
    }

    /**
     * Get blog data from SQL dump
     */
    private function getBlogData(): array
    {
        return [
            [
                'id' => 44,
                'iduser' => 1,
                'date' => '2014-10-04 16:35:00',
                'title' => 'Кипр. Непафосные бабушки и автопутешествие.',
                'title_en' => null,
                'text' => $this->getCyprusText(),
                'text_en' => null,
            ],
            [
                'id' => 45,
                'iduser' => 1,
                'date' => '2015-05-16 05:47:54',
                'title' => 'Урал 2015. Златоуст.',
                'title_en' => null,
                'text' => $this->getZlatoust2015Text(),
                'text_en' => null,
            ],
            [
                'id' => 46,
                'iduser' => 1,
                'date' => '2015-07-12 09:47:46',
                'title' => 'Северный Урал 2015',
                'title_en' => null,
                'text' => $this->getNorthUral2015Text(),
                'text_en' => null,
            ],
            [
                'id' => 47,
                'iduser' => 1,
                'date' => '2017-06-30 11:09:12',
                'title' => 'Урал. Оленьи Ручьи',
                'title_en' => null,
                'text' => $this->getOlenyRuchyiText(),
                'text_en' => null,
            ],
            [
                'id' => 48,
                'iduser' => 1,
                'date' => '2018-03-22 21:00:00',
                'title' => 'Работа. Хомяк — супер герой',
                'title_en' => 'Work. The hamster is a superhero.',
                'text' => $this->getHamsterText(),
                'text_en' => $this->getHamsterTextEn(),
            ],
            [
                'id' => 50,
                'iduser' => 1,
                'date' => '2024-12-31 17:02:50',
                'title' => 'Шри-Ланка 2023',
                'title_en' => null,
                'text' => $this->getSriLankaText(),
                'text_en' => null,
            ],
        ];
    }

    private function getCyprusText(): string
    {
        return 'Настал очередной отпуск. Все что я хотел от отпуска - это просто лежать на пляже у моря и морально отдыхать. К отпуску заранее не готовился, все случилось внезапно. Когда пришел в турагентство самым подходящим вариантом оказался Кипр.
<br/><br/>
<img src="/albums/foto/cyprus/P9230240.jpg" width="560px">
<br/><i>Оливковое дерево</i>
<br/><br/>
Наша гостиница находилась в городе Пафос. В общем в Пафосе живут совсем не пафосные английские старушки и русские туристы.
<br/><br/>
<img src="/albums/foto/cyprus/P9230121.jpg" width="560px">
<br/><i>Двор монастыря</i>
<br/><br/>
Первая экскурсия была в монастырь Кикос в горах Троодос. Путешествуйте!';
    }

    private function getZlatoust2015Text(): string
    {
        return 'Пишу отчет об очередном маленьком отпуске. На майские праздники, мы с друзьями решили съездить на Урал. Наша цель - заповедник Таганай рядом со Златоустом.
<br><img src="http://a-potap.ru/albums/foto/zlatoust/1.jpg" width="100%"><br><br>
На ночлег мы остановились у Дмитрия. С утра приехали в заповедник.
<br><br><img src="http://a-potap.ru/albums/foto/zlatoust/11.jpg" width="100%"><br><br>
Ветра не было совсем. Мы сидели и любовались. Высота горы 1100 метров. Урал - это круто.';
    }

    private function getNorthUral2015Text(): string
    {
        return 'Появился свободный вечер и я решил написать пост. В этот раз мы ездили на северный Урал покорять Конжаковский камень.
<br><img src="http://a-potap.ru/albums/foto/sever_ural/65.JPG" width="100%"><br><br>
Коротко наш план:<br>- Из Ижевска до Карпинска через Пермь ехать 12 часов.<br>- Там мы поднимаемся на Конжаковский камень, высота которого 1569 м.
<br><br><img src="http://a-potap.ru/albums/foto/sever_ural/69.JPG" width="100%"><br><i>То, ради чего вся это затея</i><br><br>
Путешествуйте!';
    }

    private function getOlenyRuchyiText(): string
    {
        return '<p>Всем привет. Недавно мы ездили в заповедник Оленьи Ручьи.</p>
<p><img src="http://a-potap.ru/albums/foto/oleny/IMG_20170610_170318.jpg" width="100%"><br><i>На входе в заповедник</i></p>
<p>День первый. Выехали мы в пятницу перед июньскими праздниками.</p>
<p><img src="http://a-potap.ru/albums/foto/oleny/IMG_20170610_181129.jpg" width="100%"><br><i>Тропа вдоль реки</i></p>
<p>Этот заповедник не похож на другие. Поездка оказалась потрясающей.</p>';
    }

    private function getHamsterText(): string
    {
        return '<p>Привет! На этот раз я расскажу о работе программистом.</p>
<img src="/img/homa.jpg" class="img-responsive">
<p>Когда я пришел на новую работу, то первое время удивлялся сколько свободы дается сотрудникам. И постепенно вливаешься в новую культуру. Но в какой то момент ответственность за проекты прокрадывается за рамки работы.</p>
<p>Не будьте хомяками, развивайтесь, мечтайте. И конечно же как можно больше занимайтесь спортом.</p>';
    }

    private function getHamsterTextEn(): string
    {
        return '<p>Hi! This time I will talk about working as a programmer.</p>
<img src="/img/homa.jpg" class="img-responsive">
<p>When I came to a new job, the first time I was surprised how much freedom is given to employees. And gradually you are merging into a new culture. But at some point, your responsibility for projects sneaks beyond the work.</p>
<p>Don\'t be hamsters, develop, dream. And definitely as much as possible exercise.</p>';
    }

    private function getSriLankaText(): string
    {
        return '<p>В декабре 2023 я ездил на Шри-Ланку. Это самая колоритная и неоднозначная страна, в которой бывал.</p>
<img src="https://a-potap.ru/albums/foto/shri-lanka/2.JPG" width="100%"><br><br>
<p>Как обычно в туре, автобус забрал меня из аэропорта и повез туристов по их отелям. Мы ехали где то в горах, когда начался тропический ливень.</p>
<img src="https://a-potap.ru/albums/foto/shri-lanka/5.JPG" width="100%"><br>
<p>Вот так я съездил на Шри-Ланка. Стоит ли ехать туда - однозначно стоит.</p>';
    }
}
