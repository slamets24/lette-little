<?php

namespace App\Services\Seo;

class FaqContent
{
    /**
     * The FAQ entries rendered on the FAQ page and in its FAQPage schema.
     *
     * Each answer is a list of parts. A part with an `href` is rendered as a
     * link: `internal` links use Inertia navigation, other links are plain
     * anchors. The schema answer is the parts' text joined together.
     *
     * @return list<array{question: string, answer: list<array{text: string, href?: string, internal?: bool}>}>
     */
    public static function items(): array
    {
        return [
            [
                'question' => 'Bagaimana cara memilih ukuran baju anak?',
                'answer' => [
                    ['text' => 'Gunakan '],
                    ['text' => 'panduan ukuran', 'href' => route('size-guide', absolute: false), 'internal' => true],
                    ['text' => ' dan sesuaikan dengan tinggi serta berat badan anak saat ini. Jika berada di antara dua ukuran, pilih ukuran yang lebih besar.'],
                ],
            ],
            [
                'question' => 'Bagaimana cara mencuci baju anak?',
                'answer' => [
                    ['text' => 'Cuci dengan siklus lembut air dingin, gunakan deterjen yang lembut, lalu jemur di tempat teduh. Lihat '],
                    ['text' => 'panduan perawatan', 'href' => route('care-guide', absolute: false), 'internal' => true],
                    ['text' => ' untuk catatan lengkapnya.'],
                ],
            ],
            [
                'question' => 'Kapan ongkos kirim dibayar?',
                'answer' => [
                    ['text' => 'Total produk dibayar saat checkout. Ongkos kirim kurir dihitung setelah kami menerima alamat Anda. Baca '],
                    ['text' => 'pengiriman & pengembalian', 'href' => route('shipping-returns', absolute: false), 'internal' => true],
                    ['text' => ' untuk waktu pengiriman dan aturan pengembalian.'],
                ],
            ],
            [
                'question' => 'Metode pembayaran apa yang tersedia?',
                'answer' => [
                    ['text' => 'Anda dapat membayar langsung melalui Midtrans, atau transfer bank ke rekening kami. Transfer bank berguna bila Anda ingin menghindari biaya payment gateway, atau saat Midtrans sedang tidak tersedia.'],
                ],
            ],
            [
                'question' => 'Bagaimana cara menghubungi Lette Little?',
                'answer' => [
                    ['text' => 'Kirim email ke '],
                    ['text' => 'hello@lettelittle.id', 'href' => 'mailto:hello@lettelittle.id'],
                    ['text' => ' atau kirim pesan lewat Instagram '],
                    ['text' => '@lettelittle.id', 'href' => 'https://instagram.com/lettelittle.id'],
                    ['text' => '.'],
                ],
            ],
        ];
    }

    /**
     * Build the schema.org FAQPage payload from the same FAQ entries.
     *
     * @return array<string, mixed>
     */
    public static function jsonLd(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => self::plainAnswer($item['answer']),
                ],
            ], self::items()),
        ];
    }

    /**
     * Join an answer's parts into plain text.
     *
     * @param  list<array{text: string, href?: string, internal?: bool}>  $answer
     */
    public static function plainAnswer(array $answer): string
    {
        return implode('', array_column($answer, 'text'));
    }
}
