<?php

declare(strict_types=1);

namespace Wexample\PhpHtml\Tests\Unit\Helper;

use PHPUnit\Framework\TestCase;
use Wexample\PhpHtml\Helper\DomHelper;

class DomHelperTest extends TestCase
{
    public function testAttributesSkipNullValues(): void
    {
        $this->assertSame(
            'class="a b" data-x="1"',
            DomHelper::buildTagAttributes(['class' => 'a b', 'id' => null, 'data-x' => 1])
        );
    }

    public function testAttributeValuesAreEscaped(): void
    {
        $this->assertSame(
            'data-props="{&quot;a&quot;:&quot;&lt;b&gt; &amp; &#039;c&#039;&quot;}"',
            DomHelper::buildTagAttributes(['data-props' => json_encode(['a' => "<b> & 'c'"])])
        );
    }

    public function testBuildTag(): void
    {
        $this->assertSame('<span class="x"></span>', DomHelper::buildTag('span', ['class' => 'x']));
        $this->assertSame('<link rel="a"/>', DomHelper::buildTag('link', ['rel' => 'a'], '', true));
        $this->assertSame('<div>body</div>', DomHelper::buildTag('div', [], 'body'));
    }

    public function testBuildStringIdentifier(): void
    {
        $this->assertSame('foo-bar', DomHelper::buildStringIdentifier('foo/bar'));
        $this->assertSame('my-component', DomHelper::buildStringIdentifier('MyComponent'));
        $this->assertSame('vue2', DomHelper::buildStringIdentifier('vue-2'));
        $this->assertSame('a-b', DomHelper::buildStringIdentifier('--a__b--'));
    }
}
