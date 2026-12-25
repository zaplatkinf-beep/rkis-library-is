<?php
declare(strict_types=1);

function renderBookCover(string $key, int $size = 44): string
{
    $s = $size;
    switch ($key) {
        case 'open_book':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M7 11C13 11 19.5 12.2 24 15.5C28.5 12.2 35 11 41 11V35.5C35 35.5 28.5 36.7 24 40C19.5 36.7 13 35.5 7 35.5V11Z" fill="#FFFFFF" stroke="#1F2937" stroke-width="2.6" stroke-linejoin="round"/>
  <path d="M24 15.5V40" stroke="#1F2937" stroke-width="2.4"/>
  <path d="M12 18H19M12 23H19M12 28H18M29 18H36M29 23H36M29 28H35" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round"/>
</svg>
SVG;
        case 'book_stack':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <rect x="8" y="30" width="32" height="10" rx="2.5" fill="#F59E0B" stroke="#1F2937" stroke-width="2.2"/>
  <rect x="13" y="33" width="24" height="4" rx="1" fill="#FEF3C7"/>
  <rect x="10" y="19" width="29" height="10" rx="2.5" fill="#3B82F6" stroke="#1F2937" stroke-width="2.2"/>
  <rect x="15" y="22" width="21" height="4" rx="1" fill="#DBEAFE"/>
  <rect x="7" y="8" width="31" height="10" rx="2.5" fill="#10B981" stroke="#1F2937" stroke-width="2.2"/>
  <rect x="12" y="11" width="23" height="4" rx="1" fill="#D1FAE5"/>
</svg>
SVG;
        case 'magic_book':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <rect x="12" y="7" width="24" height="34" rx="3" fill="#F8FAFC" stroke="#1F2937" stroke-width="2.5"/>
  <path d="M18 30L30 16" stroke="#7C3AED" stroke-width="2.6" stroke-linecap="round"/>
  <path d="M28 11L29.2 13.8L32 15L29.2 16.2L28 19L26.8 16.2L24 15L26.8 13.8L28 11Z" fill="#F59E0B"/>
  <circle cx="19" cy="17" r="1.8" fill="#A855F7"/>
</svg>
SVG;
        case 'red_book':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <rect x="10" y="6" width="28" height="36" rx="4" fill="#DC2626" stroke="#1F2937" stroke-width="2.4"/>
  <path d="M15 6V42" stroke="#991B1B" stroke-width="2.4"/>
  <rect x="14" y="34" width="22" height="5" rx="1.5" fill="#FEE2E2"/>
  <rect x="19" y="13" width="14" height="4" rx="1.5" fill="#FCA5A5"/>
</svg>
SVG;
        case 'green_book':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <rect x="10" y="6" width="28" height="36" rx="4" fill="#16A34A" stroke="#1F2937" stroke-width="2.4"/>
  <path d="M15 6V42" stroke="#14532D" stroke-width="2.4"/>
  <rect x="14" y="34" width="22" height="5" rx="1.5" fill="#DCFCE7"/>
  <rect x="19" y="13" width="14" height="4" rx="1.5" fill="#86EFAC"/>
</svg>
SVG;
        case 'alchemist':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M23 6L26.5 16.5L37 20L26.5 23.5L23 34L19.5 23.5L9 20L19.5 16.5L23 6Z" fill="#FACC15" stroke="#1F2937" stroke-width="2.2" stroke-linejoin="round"/>
  <path d="M35 28L37 33L42 35L37 37L35 42L33 37L28 35L33 33L35 28Z" fill="#FDE047" stroke="#1F2937" stroke-width="2" stroke-linejoin="round"/>
  <path d="M13 30L14.5 33.5L18 35L14.5 36.5L13 40L11.5 36.5L8 35L11.5 33.5L13 30Z" fill="#FEF08A" stroke="#1F2937" stroke-width="1.8" stroke-linejoin="round"/>
</svg>
SVG;
        case 'bird_book':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M14 26C14 17 20 11 27 11C31 11 34 14 34 18C34 22 36 26 39 30C35 34 29 36 22 36C16 36 14 32 14 26Z" fill="#DC2626" stroke="#1F2937" stroke-width="2.3" stroke-linejoin="round"/>
  <path d="M32 16L40 18L33 21" fill="#F59E0B" stroke="#1F2937" stroke-width="2" stroke-linejoin="round"/>
  <circle cx="28" cy="17" r="2" fill="#111827"/>
  <path d="M20 36V42M26 36V42M16 42H30" stroke="#1F2937" stroke-width="2.2" stroke-linecap="round"/>
  <path d="M18 24C22 23 26 25 29 29" stroke="#7F1D1D" stroke-width="2.2" stroke-linecap="round"/>
</svg>
SVG;
        case 'dune_cactus':
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <circle cx="34" cy="13" r="6" fill="#FACC15" stroke="#1F2937" stroke-width="2"/>
  <path d="M22 40V14C22 11.8 23.8 10 26 10C28.2 10 30 11.8 30 14V40" fill="#22C55E" stroke="#1F2937" stroke-width="2.2"/>
  <path d="M22 28H15C13.3 28 12 26.7 12 25V18C12 16.3 13.3 15 15 15C16.7 15 18 16.3 18 18V23H22" fill="#22C55E" stroke="#1F2937" stroke-width="2.2"/>
  <path d="M30 31H36C37.7 31 39 29.7 39 28V23C39 21.3 37.7 20 36 20C34.3 20 33 21.3 33 23V26H30" fill="#22C55E" stroke="#1F2937" stroke-width="2.2"/>
  <path d="M7 40H41" stroke="#D97706" stroke-width="3" stroke-linecap="round"/>
</svg>
SVG;
        default:
            return <<<SVG
<svg width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <rect x="10" y="6" width="28" height="36" rx="4" fill="#7C3AED" stroke="#1F2937" stroke-width="2.4"/>
  <path d="M15 6V42" stroke="#4C1D95" stroke-width="2.4"/>
  <rect x="14" y="34" width="22" height="5" rx="1.5" fill="#EDE9FE"/>
  <rect x="19" y="13" width="14" height="4" rx="1.5" fill="#C4B5FD"/>
</svg>
SVG;
    }
}
