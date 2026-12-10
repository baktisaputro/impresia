<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use InvalidArgumentException;

/**
 * Sanitasi SVG (dipakai hanya untuk logo). Daftar putih elemen dan atribut; menolak skrip, event handler,
 * foreignObject, referensi eksternal, dan URL javascript:/data: di href.
 */
class SvgSanitizer
{
    private const ELEMENTS = [
        'svg', 'g', 'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'text', 'tspan', 'defs',
        'lineargradient', 'radialgradient', 'stop', 'clippath', 'mask', 'use', 'title', 'desc', 'symbol', 'pattern',
    ];

    private const ATTRIBUTES = [
        'xmlns', 'xmlns:xlink', 'version', 'viewbox', 'width', 'height', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'cx', 'cy', 'r', 'rx', 'ry',
        'd', 'points', 'fill', 'fill-opacity', 'fill-rule', 'clip-rule', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin',
        'stroke-miterlimit', 'stroke-dasharray', 'stroke-dashoffset', 'stroke-opacity', 'opacity', 'transform', 'id', 'class',
        'offset', 'stop-color', 'stop-opacity', 'gradientunits', 'gradienttransform', 'spreadmethod', 'fx', 'fy',
        'clip-path', 'mask', 'href', 'xlink:href', 'font-family', 'font-size', 'font-weight', 'letter-spacing', 'text-anchor',
        'dominant-baseline', 'preserveaspectratio', 'role', 'aria-label', 'aria-hidden', 'patternunits', 'patterntransform',
        'maskunits', 'clippathunits', 'style',
    ];

    public function sanitize(string $svg): string
    {
        if (preg_match('/<!ENTITY|<!DOCTYPE/i', $svg)) {
            throw new InvalidArgumentException('SVG berisi DOCTYPE/ENTITY dan ditolak.');
        }

        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($svg, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded || ! $dom->documentElement || strtolower($dom->documentElement->localName) !== 'svg') {
            throw new InvalidArgumentException('Berkas bukan SVG yang valid.');
        }

        $this->clean($dom->documentElement);

        return $dom->saveXML($dom->documentElement);
    }

    private function clean(DOMElement $el): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->nodeName);
            $value = trim($attr->nodeValue ?? '');
            $bad = ! in_array($name, self::ATTRIBUTES, true)
                || str_starts_with($name, 'on')
                || (in_array($name, ['href', 'xlink:href'], true) && ! str_starts_with($value, '#'))
                || ($name === 'style' && preg_match('/url\s*\(|expression|javascript:|@import/i', $value))
                || preg_match('/javascript:|data:/i', $value);
            if ($bad) {
                $el->removeAttributeNode($attr);
            }
        }

        foreach (iterator_to_array($el->childNodes) as $child) {
            $this->cleanNode($el, $child);
        }
    }

    private function cleanNode(DOMElement $parent, DOMNode $child): void
    {
        if ($child instanceof DOMElement) {
            if (! in_array(strtolower($child->localName), self::ELEMENTS, true)) {
                $parent->removeChild($child);

                return;
            }
            $this->clean($child);

            return;
        }

        // Teks biasa boleh; komentar, CDATA, dan instruksi pemrosesan dibuang.
        if ($child->nodeType !== XML_TEXT_NODE) {
            $parent->removeChild($child);
        }
    }
}
