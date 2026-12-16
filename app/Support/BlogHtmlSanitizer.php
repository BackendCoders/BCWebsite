<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class BlogHtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'a', 'article', 'b', 'blockquote', 'br', 'caption', 'code', 'col', 'colgroup',
        'del', 'div', 'em', 'figcaption', 'figure', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'hr', 'i', 'img', 'li', 'ol', 'p', 'pre', 's', 'section', 'small', 'source',
        'span', 'strong', 'sub', 'sup', 'table', 'tbody', 'td', 'tfoot', 'th', 'thead',
        'tr', 'u', 'ul', 'video', 'iframe',
    ];

    private const DROP_TAGS = [
        'applet', 'base', 'button', 'embed', 'form', 'input', 'link', 'math', 'meta',
        'object', 'script', 'select', 'style', 'svg', 'template', 'textarea',
    ];

    private const STYLE_PROPERTIES = [
        'background', 'background-color', 'border', 'border-bottom', 'border-bottom-color',
        'border-bottom-style', 'border-bottom-width', 'border-collapse', 'border-color',
        'border-left', 'border-left-color', 'border-left-style', 'border-left-width',
        'border-radius', 'border-right', 'border-right-color', 'border-right-style',
        'border-right-width', 'border-spacing', 'border-style', 'border-top',
        'border-top-color', 'border-top-style', 'border-top-width', 'border-width',
        'box-shadow', 'box-sizing', 'color', 'display', 'font-family', 'font-size', 'font-style',
        'font-weight', 'height', 'line-height', 'margin', 'margin-bottom', 'margin-left',
        'margin-right', 'margin-top', 'max-height', 'max-width', 'min-height', 'min-width',
        'overflow', 'overflow-x', 'overflow-y', 'padding', 'padding-bottom', 'padding-left',
        'padding-right', 'padding-top', 'table-layout', 'text-align', 'text-decoration',
        'vertical-align', 'white-space', 'width',
    ];

    public function sanitize(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="utf-8" ?><html><body><div id="blog-content-root">'.$html.'</div></body></html>',
            LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);

        $root = (new \DOMXPath($document))->query('//*[@id="blog-content-root"]')?->item(0);
        if (! $root) {
            return '';
        }

        $this->restoreEscapedMarkup($document, $root);
        $this->sanitizeChildren($root);
        $this->wrapTablesForSmallScreens($document, $root);

        $safeHtml = '';
        foreach ($root->childNodes as $child) {
            $safeHtml .= $document->saveHTML($child);
        }

        return trim($safeHtml);
    }

    private function wrapTablesForSmallScreens(DOMDocument $document, DOMNode $root): void
    {
        $tables = [];
        foreach ($root->getElementsByTagName('table') as $table) {
            $tables[] = $table;
        }

        foreach ($tables as $table) {
            $parent = $table->parentNode;
            if (! $parent) {
                continue;
            }

            if ($parent instanceof DOMElement
                && in_array('blog-table-responsive', preg_split('/\s+/', trim($parent->getAttribute('class'))) ?: [], true)) {
                continue;
            }

            $wrapper = $document->createElement('div');
            $wrapper->setAttribute('class', 'blog-table-responsive');
            $wrapper->setAttribute('style', 'max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch');
            $parent->insertBefore($wrapper, $table);
            $wrapper->appendChild($table);
        }
    }

    private function restoreEscapedMarkup(DOMDocument $document, DOMNode $parent, bool $insideCode = false): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if ($child->nodeType === XML_ELEMENT_NODE) {
                $tag = strtolower($child->nodeName);
                $this->restoreEscapedMarkup($document, $child, $insideCode || in_array($tag, ['code', 'pre'], true));
                continue;
            }

            if ($insideCode || $child->nodeType !== XML_TEXT_NODE || ! $this->looksLikeEncodedMarkup($child->nodeValue ?? '')) {
                continue;
            }

            $fragment = $this->parseFragment($document, (string) $child->nodeValue);
            if ($fragment === []) {
                continue;
            }

            $replaceParagraph = $parent instanceof DOMElement
                && strtolower($parent->tagName) === 'p'
                && $parent->childNodes->length === 1
                && count(array_filter($fragment, fn (DOMNode $node): bool => $node->nodeType === XML_ELEMENT_NODE
                    && in_array(strtolower($node->nodeName), ['table', 'div', 'section', 'article', 'ul', 'ol', 'blockquote', 'figure'], true))) > 0;

            if ($replaceParagraph && $parent->parentNode) {
                foreach ($fragment as $fragmentChild) {
                    $parent->parentNode->insertBefore($fragmentChild, $parent);
                }
                $parent->parentNode->removeChild($parent);
                continue;
            }

            foreach ($fragment as $fragmentChild) {
                $parent->insertBefore($fragmentChild, $child);
            }
            $parent->removeChild($child);
        }
    }

    private function looksLikeEncodedMarkup(string $text): bool
    {
        return preg_match(
            '~</?\s*(?:table|caption|colgroup|col|thead|tbody|tfoot|tr|th|td|div|section|article|p|h[1-6]|ul|ol|li|blockquote|figure|figcaption|span|strong|em|img|br|hr)\b[^>]*>~i',
            $text
        ) === 1;
    }

    /** @return list<DOMNode> */
    private function parseFragment(DOMDocument $target, string $html): array
    {
        $fragmentDocument = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);
        $fragmentDocument->loadHTML(
            '<?xml encoding="utf-8" ?><html><body><div id="fragment-root">'.$html.'</div></body></html>',
            LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);

        $fragmentRoot = (new \DOMXPath($fragmentDocument))->query('//*[@id="fragment-root"]')?->item(0);
        if (! $fragmentRoot) {
            return [];
        }

        $nodes = [];
        foreach ($fragmentRoot->childNodes as $child) {
            $nodes[] = $target->importNode($child, true);
        }

        return $nodes;
    }

    private function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if ($child->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }

            $tag = strtolower($child->nodeName);
            if (in_array($tag, self::DROP_TAGS, true)) {
                $parent->removeChild($child);
                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                $this->sanitizeChildren($child);
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $this->sanitizeAttributes($child, $tag);
            $this->sanitizeChildren($child);
        }
    }

    private function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->name);
            $value = trim($attribute->value);

            if (str_starts_with($name, 'on') || str_starts_with($name, 'srcdoc')) {
                $element->removeAttributeNode($attribute);
                continue;
            }

            if ($name === 'style') {
                $safeStyle = $this->sanitizeStyle($value);
                if ($safeStyle === '') {
                    $element->removeAttributeNode($attribute);
                } else {
                    $element->setAttribute('style', $safeStyle);
                }
                continue;
            }

            if (in_array($name, ['class', 'title', 'lang', 'dir', 'role', 'aria-label', 'aria-describedby', 'aria-hidden'], true)) {
                if (preg_match('/[<>\x00-\x1F]/', $value)) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if ($name === 'id') {
                if (! preg_match('/^[A-Za-z0-9][A-Za-z0-9_.:-]*$/', $value)) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if (preg_match('/^aria-[a-z0-9-]+$/', $name) || preg_match('/^data-[a-z0-9-]+$/', $name)) {
                if (preg_match('/[<>\x00-\x1F]/', $value)) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if ($tag === 'a' && $name === 'href') {
                if (! $this->isSafeUrl($value, ['http', 'https', 'mailto', 'tel'])) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if ($tag === 'a' && in_array($name, ['target', 'rel'], true)) {
                if ($name === 'target' && ! in_array($value, ['_blank', '_self'], true)) {
                    $element->removeAttributeNode($attribute);
                } elseif ($name === 'rel' && preg_match('/[^a-z\s-]/i', $value)) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if ($tag === 'img' && $name === 'src') {
                if (! $this->isSafeUrl($value, ['http', 'https'])) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if ($tag === 'img' && in_array($name, ['alt', 'width', 'height', 'loading', 'decoding'], true)) {
                if (in_array($name, ['width', 'height'], true) && ! ctype_digit($value)) {
                    $element->removeAttributeNode($attribute);
                } elseif ($name === 'loading' && ! in_array($value, ['lazy', 'eager'], true)) {
                    $element->removeAttributeNode($attribute);
                } elseif ($name === 'decoding' && ! in_array($value, ['async', 'sync', 'auto'], true)) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if (in_array($tag, ['td', 'th'], true) && in_array($name, ['colspan', 'rowspan', 'headers'], true)) {
                if (in_array($name, ['colspan', 'rowspan'], true) && (! ctype_digit($value) || (int) $value < 1 || (int) $value > 100)) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if ($tag === 'th' && $name === 'scope') {
                if (! in_array($value, ['row', 'col', 'rowgroup', 'colgroup'], true)) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if ($tag === 'ol' && $name === 'start' && preg_match('/^-?\d{1,6}$/', $value)) {
                continue;
            }

            if ($tag === 'li' && $name === 'value' && preg_match('/^-?\d{1,6}$/', $value)) {
                continue;
            }

            if ($tag === 'iframe' && in_array($name, ['src', 'title', 'width', 'height', 'allowfullscreen', 'allow', 'loading', 'referrerpolicy'], true)) {
                if ($name === 'src' && ! $this->isSafeEmbedUrl($value)) {
                    $element->removeAttributeNode($attribute);
                } elseif (in_array($name, ['width', 'height'], true) && ! preg_match('/^\d{1,4}$/', $value)) {
                    $element->removeAttributeNode($attribute);
                } elseif ($name === 'allow' && preg_match('/[^a-z0-9\s;\-]/i', $value)) {
                    $element->removeAttributeNode($attribute);
                } elseif ($name === 'referrerpolicy' && $value !== 'strict-origin-when-cross-origin') {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if (in_array($tag, ['video', 'source'], true) && $name === 'src') {
                if (! $this->isSafeUrl($value, ['http', 'https'])) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            if (in_array($tag, ['video', 'source'], true) && in_array($name, ['controls', 'poster', 'type', 'preload', 'width', 'height'], true)) {
                if ($name === 'poster' && ! $this->isSafeUrl($value, ['http', 'https'])) {
                    $element->removeAttributeNode($attribute);
                }
                continue;
            }

            $element->removeAttributeNode($attribute);
        }

        if ($tag === 'a' && strtolower($element->getAttribute('target')) === '_blank') {
            $rels = preg_split('/\s+/', strtolower($element->getAttribute('rel'))) ?: [];
            $element->setAttribute('rel', implode(' ', array_values(array_unique(array_filter(array_merge($rels, ['noopener', 'noreferrer']))))));
        }

        if ($tag === 'iframe') {
            $element->setAttribute('loading', 'lazy');
            $element->setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
            $element->setAttribute('sandbox', 'allow-scripts allow-same-origin allow-presentation');
        }
    }

    private function sanitizeStyle(string $style): string
    {
        $safeDeclarations = [];

        foreach (explode(';', $style) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }

            [$property, $value] = array_map('trim', explode(':', $declaration, 2));
            $property = strtolower($property);
            $value = trim($value);

            if (! in_array($property, self::STYLE_PROPERTIES, true)
                || $value === ''
                || preg_match('/url\s*\(|expression|javascript:|behavior\s*:|@import|var\s*\(|--/i', $value)
                || str_contains($value, '\\')
                || preg_match('/[<>\x00-\x1F]/', $value)
                || ! preg_match("~^[A-Za-z0-9#(),.%+/\\-'\"\\s]+$~", $value)) {
                continue;
            }

            $safeDeclarations[] = $property.': '.$value;
        }

        return implode('; ', $safeDeclarations);
    }

    private function isSafeUrl(string $url, array $allowedSchemes): bool
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '//') || str_contains($url, '\\') || preg_match('/[\x00-\x20]/', $url)) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if ($scheme === null) {
            return ! str_starts_with(strtolower($url), 'data:');
        }

        return in_array(strtolower((string) $scheme), $allowedSchemes, true)
            && in_array(strtolower((string) $scheme), ['http', 'https', 'mailto', 'tel'], true);
    }

    private function isSafeEmbedUrl(string $url): bool
    {
        if (! $this->isSafeUrl($url, ['https'])) {
            return false;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return in_array($host, ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com', 'player.vimeo.com'], true)
            && preg_match('~^/(?:embed/|video/)~', (string) parse_url($url, PHP_URL_PATH)) === 1;
    }
}
