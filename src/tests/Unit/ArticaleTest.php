<?php

namespace Tests\Unit;
use Article;
use Tests\TestCase;

require_once __DIR__ . '/../../app/Models/article.php';

class ArticaleTest extends TestCase
{
    public function testArticleTitle()
    {
        $article = new Article();

        $title = $article->getTitle();

        $this->assertSame('Mon premier article', $title);
    }
}
