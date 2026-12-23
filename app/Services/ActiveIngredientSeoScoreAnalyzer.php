<?php

namespace App\Services;

/**
 * SEO Score Analyzer riêng cho trang Hoạt chất.
 *
 * Thang điểm SEO: 100 điểm
 *
 * - Tiêu đề (Meta Title)              10đ
 * - Mô tả (Meta Description)          10đ
 * - Slug/URL                           8đ
 * - Thẻ H1                             6đ
 * - Thẻ H2 đầu tiên                    6đ
 * - Phân bổ H2/H3 còn lại               3đ
 * - Độ dài nội dung                   11đ
 * - Mật độ từ khóa                    10đ
 * - Internal link                     10đ
 * - Mở bài                              7đ
 * - Câu hỏi thường gặp                 11đ
 * - Kết bài                              8đ
 *
 * Không chấm điểm ảnh đại diện hoặc hình ảnh.
 * Tách biệt hoàn toàn với ArticleSeoScoreAnalyzer.
 */

class ActiveIngredientSeoScoreAnalyzer
{
    protected $keyword;
    protected $title;
    protected $metaDescription;
    protected $slug;
    protected $contentHtml;
    protected $currentHost;

    protected $checks = array();
    protected $score = 0;

    protected static $maxScores = array(
        'title'                => 10,
        'meta_description'     => 10,
        'slug'                 => 8,
        'h1'                   => 6,
        'h2_first'              => 6,
        'heading_distribution' => 3,
        'content_length'       => 11,
        'keyword_density'      => 10,
        'internal_links'       => 10,
        'opening_paragraph'    => 7,
        'faq'                  => 11,
        'closing_paragraph'    => 8,
    );

    public function __construct(
        $keyword,
        $title,
        $metaDescription,
        $slug,
        $contentHtml,
        $currentHost = null
    ) {
        $this->keyword = trim($keyword);
        $this->title = trim($title);
        $this->metaDescription = trim($metaDescription);
        $this->slug = trim($slug);
        $this->contentHtml = $contentHtml !== null ? $contentHtml : '';
        $this->currentHost = $currentHost;
    }

    /**
     * Chạy toàn bộ quy trình phân tích SEO.
     */
    public function analyze()
    {
        $this->checks = array();
        $this->score = 0;

        $this->checkTitle();
        $this->checkMetaDescription();
        $this->checkSlug();
        $this->checkHeadingStructure();
        $this->checkContentLength();
        $this->checkKeywordDensity();
        $this->checkInternalLinks();
        $this->checkOpeningParagraph();
        $this->checkFaq();
        $this->checkClosingParagraph();

        return array(
            'score'     => $this->score,
            'max_score' => array_sum(self::$maxScores),
            'grade'     => $this->grade($this->score),
            'checks'    => $this->checks,
        );
    }

    /**
     * Xếp loại SEO.
     */
    protected function grade($score)
    {
        if ($score >= 80) {
            return array('label' => 'Tốt', 'color' => 'green');
        }

        if ($score >= 50) {
            return array('label' => 'Trung bình', 'color' => 'orange');
        }

        return array('label' => 'Kém', 'color' => 'red');
    }

    /**
     * Thêm kết quả kiểm tra.
     */
    protected function addCheck($key, $label, $status, $message, $score)
    {
        $score = max(0, min($score, self::$maxScores[$key]));

        $this->checks[] = array(
            'key'       => $key,
            'label'     => $label,
            'status'    => $status,
            'message'   => $message,
            'score'     => $score,
            'max_score' => self::$maxScores[$key],
        );

        $this->score += $score;
    }

    /**
     * Kiểm tra từ khóa trong nội dung.
     */
    protected function containsKeyword($text)
    {
        if ($this->keyword === '') {
            return false;
        }

        return mb_stripos($text, $this->keyword) !== false;
    }

    /**
     * Loại bỏ HTML.
     */
    protected function stripHtml($html)
    {
        $text = preg_replace(
            '/<(script|style)\b[^>]*>.*?<\/\1>/is',
            ' ',
            $html
        );

        if ($text === null) {
            $text = $html;
        }

        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

        $clean = preg_replace('/\s+/u', ' ', $text);

        if ($clean !== null) {
            $text = $clean;
        }

        return trim($text);
    }

    /**
     * Đếm số từ.
     */
    protected function wordCount($text)
    {
        $text = trim($text);

        if ($text === '') {
            return 0;
        }

        return count(preg_split('/\s+/u', $text));
    }

    /**
     * Bỏ dấu tiếng Việt.
     */
    public static function removeAccents($str)
    {
        $str = mb_strtolower($str, 'UTF-8');

        $accents = array(
            'à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ',
            'è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
            'ì','í','ị','ỉ','ĩ',
            'ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
            'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
            'ỳ','ý','ỵ','ỷ','ỹ','đ'
        );

        $noAccents = array(
            'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
            'e','e','e','e','e','e','e','e','e','e','e',
            'i','i','i','i','i',
            'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
            'u','u','u','u','u','u','u','u','u','u','u',
            'y','y','y','y','y','d'
        );

        return str_replace($accents, $noAccents, $str);
    }

    /**
     * Chuyển chuỗi thành slug.
     */
    public static function slugify($str)
    {
        $str = self::removeAccents($str);

        $clean = preg_replace('/[^a-z0-9\s-]/', '', $str);

        if ($clean !== null) {
            $str = $clean;
        }

        $clean = preg_replace('/[\s-]+/', '-', trim($str));

        if ($clean !== null) {
            $str = $clean;
        }

        return trim($str, '-');
    }

    /**
     * 1. Kiểm tra tiêu đề: 10 điểm.
     */
    protected function checkTitle()
    {
        $len = mb_strlen($this->title);

        if ($this->title === '') {
            $this->addCheck(
                'title',
                'Tiêu đề hoạt chất',
                'bad',
                'Chưa nhập tiêu đề.',
                0
            );
            return;
        }

        $hasKeyword = $this->containsKeyword($this->title);

        if ($len > 60) {
            $this->addCheck(
                'title',
                'Tiêu đề hoạt chất',
                'warning',
                "Tiêu đề dài {$len} ký tự, nên rút gọn dưới 60 ký tự.",
                $hasKeyword ? 6 : 3
            );
        } elseif (!$hasKeyword) {
            $this->addCheck(
                'title',
                'Tiêu đề hoạt chất',
                'warning',
                'Độ dài tốt nhưng thiếu từ khóa chính.',
                4
            );
        } else {
            $this->addCheck(
                'title',
                'Tiêu đề hoạt chất',
                'good',
                "Độ dài {$len} ký tự và có chứa từ khóa chính.",
                10
            );
        }
    }

    /**
     * 2. Kiểm tra Meta Description: 10 điểm.
     */
    protected function checkMetaDescription()
    {
        $len = mb_strlen($this->metaDescription);

        if ($this->metaDescription === '') {
            $this->addCheck(
                'meta_description',
                'Mô tả ngắn',
                'bad',
                'Chưa nhập mô tả.',
                0
            );
            return;
        }

        $hasKeyword = $this->containsKeyword($this->metaDescription);

        if ($len > 155) {
            $this->addCheck(
                'meta_description',
                'Mô tả ngắn',
                'warning',
                "Mô tả dài {$len} ký tự, nên rút gọn dưới 155 ký tự.",
                $hasKeyword ? 6 : 3
            );
        } elseif (!$hasKeyword) {
            $this->addCheck(
                'meta_description',
                'Mô tả ngắn',
                'warning',
                'Độ dài tốt nhưng thiếu từ khóa chính.',
                4
            );
        } else {
            $this->addCheck(
                'meta_description',
                'Mô tả ngắn',
                'good',
                "Độ dài {$len} ký tự và có chứa từ khóa chính.",
                10
            );
        }
    }

    /**
     * 3. Kiểm tra Slug: 8 điểm.
     */
    protected function checkSlug()
    {
        if ($this->slug === '') {
            $this->addCheck(
                'slug',
                'Đường dẫn (Slug/URL)',
                'bad',
                'Chưa nhập slug.',
                0
            );
            return;
        }

        $len = mb_strlen($this->slug);

        $isCleanFormat = (bool) preg_match(
            '/^[a-z0-9]+(-[a-z0-9]+)*$/',
            $this->slug
        );

        $keywordSlug = $this->keyword !== ''
            ? self::slugify($this->keyword)
            : '';

        $hasKeyword = $keywordSlug !== ''
            && strpos($this->slug, $keywordSlug) !== false;

        $issues = array();

        if (!$isCleanFormat) {
            $issues[] = 'còn dấu/khoảng trắng/ký tự lạ';
        }

        if ($len > 75) {
            $issues[] = "dài {$len} ký tự, nên dưới 75 ký tự";
        }

        if (!$hasKeyword) {
            $issues[] = 'thiếu từ khóa chính';
        }

        if (empty($issues)) {
            $this->addCheck(
                'slug',
                'Đường dẫn (Slug/URL)',
                'good',
                'Slug đúng chuẩn, có chứa từ khóa và độ dài hợp lý.',
                8
            );
        } else {
            $score = 8 - (count($issues) * 3);

            $this->addCheck(
                'slug',
                'Đường dẫn (Slug/URL)',
                count($issues) >= 2 ? 'bad' : 'warning',
                'Slug ' . implode('; ', $issues) . '.',
                max($score, 0)
            );
        }
    }

    /**
     * Lấy toàn bộ H1/H2/H3 theo thứ tự xuất hiện.
     */
    protected function extractHeadings()
    {
        preg_match_all(
            '/<(h1|h2|h3)\b[^>]*>(.*?)<\/\1>/is',
            $this->contentHtml,
            $m,
            PREG_SET_ORDER
        );

        $headings = array();

        foreach ($m as $match) {
            $headings[] = array(
                'tag'  => strtolower($match[1]),
                'text' => trim(strip_tags($match[2])),
            );
        }

        return $headings;
    }

    /**
     * Lấy nội dung từ một H2 có chứa từ khóa chỉ định.
     */
    protected function getContentFromHeading($keywordText)
    {
        if (!preg_match_all(
            '/<h2\b[^>]*>(.*?)<\/h2>/is',
            $this->contentHtml,
            $m,
            PREG_OFFSET_CAPTURE
        )) {
            return null;
        }

        foreach ($m[1] as $match) {
            $headingText = trim(strip_tags($match[0]));
            $normalized = self::removeAccents($headingText);

            if (strpos($normalized, $keywordText) !== false) {
                $offset = $match[1];

                return substr($this->contentHtml, $offset);
            }
        }

        return null;
    }

    /**
     * 4. Kiểm tra cấu trúc Heading: 15 điểm.
     */
    protected function checkHeadingStructure()
    {
        $headings = $this->extractHeadings();

        $h1s = array();
        $h2s = array();
        $h3s = array();

        foreach ($headings as $h) {
            if ($h['tag'] === 'h1') {
                $h1s[] = $h['text'];
            }

            if ($h['tag'] === 'h2') {
                $h2s[] = $h['text'];
            }

            if ($h['tag'] === 'h3') {
                $h3s[] = $h['text'];
            }
        }

        // H1: 6 điểm
        // H1 mặc định được lấy từ tiêu đề trang, không cần khai báo trong content.
        $h1Count = 1 + count($h1s);

        if ($h1Count === 1) {
            $this->addCheck(
                'h1',
                'Thẻ H1',
                'good',
                'Trang đã có 1 thẻ H1 từ tiêu đề hoạt chất.',
                6
            );
        } else {
            $this->addCheck(
                'h1',
                'Thẻ H1',
                'warning',
                'Trang có tổng cộng ' . $h1Count . ' thẻ H1, chỉ nên có 1 thẻ H1.',
                2
            );
        }

        // H2 đầu tiên: 6 điểm
        if (count($h2s) === 0) {
            $this->addCheck(
                'h2_first',
                'Thẻ H2 đầu tiên',
                'bad',
                'Chưa có thẻ H2 nào trong nội dung.',
                0
            );
        } elseif (!$this->containsKeyword($h2s[0])) {
            $this->addCheck(
                'h2_first',
                'Thẻ H2 đầu tiên',
                'warning',
                'H2 đầu tiên chưa chứa từ khóa chính.',
                2
            );
        } else {
            $this->addCheck(
                'h2_first',
                'Thẻ H2 đầu tiên',
                'good',
                'H2 đầu tiên có chứa từ khóa chính.',
                6
            );
        }

        // Phân bổ H2/H3: 3 điểm
        $totalOtherHeadings = count($h2s)
            + count($h3s)
            - (count($h2s) > 0 ? 1 : 0);

        if ($totalOtherHeadings >= 3) {
            $this->addCheck(
                'heading_distribution',
                'Phân bổ H2/H3',
                'good',
                "Có {$totalOtherHeadings} tiêu đề mục khác, nội dung được chia bố cục rõ ràng.",
                3
            );
        } elseif ($totalOtherHeadings >= 1) {
            $this->addCheck(
                'heading_distribution',
                'Phân bổ H2/H3',
                'warning',
                "Chỉ có {$totalOtherHeadings} tiêu đề mục khác, nên chia nội dung thành nhiều mục hơn.",
                1
            );
        } else {
            $this->addCheck(
                'heading_distribution',
                'Phân bổ H2/H3',
                'bad',
                'Nội dung chưa được chia thành các mục H2/H3 rõ ràng.',
                0
            );
        }
    }

    /**
     * 5. Độ dài nội dung: 11 điểm.
     */
    protected function checkContentLength()
    {
        $text = $this->stripHtml($this->contentHtml);
        $words = $this->wordCount($text);

        if ($words >= 1500 && $words <= 2500) {
            $this->addCheck(
                'content_length',
                'Độ dài nội dung',
                'good',
                "Nội dung có {$words} từ, nằm trong khoảng 1.500-2.500 từ.",
                11
            );
        } elseif (
            ($words >= 1000 && $words < 1500)
            || ($words > 2500 && $words <= 3000)
        ) {
            $this->addCheck(
                'content_length',
                'Độ dài nội dung',
                'warning',
                "Nội dung có {$words} từ, gần đạt khoảng khuyến nghị 1.500-2.500 từ.",
                7
            );
        } else {
            $this->addCheck(
                'content_length',
                'Độ dài nội dung',
                'bad',
                "Nội dung có {$words} từ, nên viết trong khoảng 1.500-2.500 từ.",
                $words > 0 ? 3 : 0
            );
        }
    }

    /**
     * 6. Mật độ từ khóa: 10 điểm.
     */
    protected function checkKeywordDensity()
    {
        if ($this->keyword === '') {
            $this->addCheck(
                'keyword_density',
                'Mật độ từ khóa',
                'bad',
                'Chưa có từ khóa chính để kiểm tra.',
                0
            );
            return;
        }

        $text = $this->stripHtml($this->contentHtml);
        $totalWords = $this->wordCount($text);

        if ($totalWords === 0) {
            $this->addCheck(
                'keyword_density',
                'Mật độ từ khóa',
                'bad',
                'Chưa có nội dung.',
                0
            );
            return;
        }

        $keywordWordCount = count(
            preg_split('/\s+/u', trim($this->keyword))
        );

        $pattern = '/' . preg_quote($this->keyword, '/') . '/iu';

        $occurrences = preg_match_all($pattern, $text);

        $density = (
            $occurrences * $keywordWordCount / $totalWords
        ) * 100;

        $densityRounded = round($density, 2);

        if ($density >= 1 && $density <= 2) {
            $this->addCheck(
                'keyword_density',
                'Mật độ từ khóa',
                'good',
                "Từ khóa xuất hiện {$occurrences} lần, mật độ {$densityRounded}% (đạt 1-2%).",
                10
            );
        } elseif ($density > 0 && $density < 1) {
            $this->addCheck(
                'keyword_density',
                'Mật độ từ khóa',
                'warning',
                "Mật độ {$densityRounded}%, hơi thấp, nên tăng nhẹ (mục tiêu 1-2%).",
                5
            );
        } elseif ($density > 2 && $density <= 3.5) {
            $this->addCheck(
                'keyword_density',
                'Mật độ từ khóa',
                'warning',
                "Mật độ {$densityRounded}%, hơi cao, tránh nhồi nhét từ khóa (mục tiêu 1-2%).",
                5
            );
        } else {
            $this->addCheck(
                'keyword_density',
                'Mật độ từ khóa',
                'bad',
                "Mật độ {$densityRounded}%, quá thấp hoặc quá cao so với mục tiêu 1-2%.",
                1
            );
        }
    }

    /**
     * 7. Kiểm tra liên kết: 10 điểm.
     * Chấp nhận cả liên kết nội bộ và liên kết bên ngoài.
     */
    protected function checkInternalLinks()
    {
        preg_match_all(
            '/<a\b[^>]*\bhref\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))[^>]*>/i',
            $this->contentHtml,
            $matches,
            PREG_SET_ORDER
        );

        $count = 0;

        foreach ($matches as $match) {
            $href = '';

            if (isset($match[1]) && $match[1] !== '') {
                $href = $match[1];
            } elseif (isset($match[2]) && $match[2] !== '') {
                $href = $match[2];
            } elseif (isset($match[3])) {
                $href = $match[3];
            }

            $href = trim(html_entity_decode($href, ENT_QUOTES, 'UTF-8'));

            if (
                $href === ''
                || strpos($href, '#') === 0
                || stripos($href, 'javascript:') === 0
                || stripos($href, 'mailto:') === 0
                || stripos($href, 'tel:') === 0
                || stripos($href, 'data:') === 0
            ) {
                continue;
            }

            $count++;
        }

        if ($count >= 3) {
            $this->addCheck(
                'internal_links',
                'Liên kết',
                'good',
                "Có {$count} liên kết hợp lệ trong nội dung, đạt yêu cầu ít nhất 3 liên kết.",
                10
            );
        } elseif ($count > 0) {
            $this->addCheck(
                'internal_links',
                'Liên kết',
                'warning',
                "Có {$count} liên kết hợp lệ, nên bổ sung ít nhất 3 liên kết.",
                5
            );
        } else {
            $this->addCheck(
                'internal_links',
                'Liên kết',
                'bad',
                'Chưa có liên kết hợp lệ trong nội dung.',
                0
            );
        }
    }

    /**
     * Lấy danh sách đoạn văn.
     */
    protected function getParagraphs()
    {
        preg_match_all(
            '/<p\b[^>]*>(.*?)<\/p>/is',
            $this->contentHtml,
            $m
        );

        $paragraphs = array();

        if (isset($m[1])) {
            foreach ($m[1] as $p) {
                $text = trim(strip_tags($p));

                if ($text !== '') {
                    $paragraphs[] = $text;
                }
            }
        }

        return $paragraphs;
    }

    /**
     * 8. Mở bài: 7 điểm.
     */
    protected function checkOpeningParagraph()
    {
        $paragraphs = $this->getParagraphs();

        if (empty($paragraphs)) {
            $this->addCheck(
                'opening_paragraph',
                'Mở bài',
                'bad',
                'Chưa có đoạn văn (thẻ <p>) nào trong nội dung.',
                0
            );
            return;
        }

        if ($this->containsKeyword($paragraphs[0])) {
            $this->addCheck(
                'opening_paragraph',
                'Mở bài',
                'good',
                'Đoạn mở bài có chứa từ khóa chính.',
                7
            );
        } else {
            $this->addCheck(
                'opening_paragraph',
                'Mở bài',
                'warning',
                'Đoạn mở bài chưa chứa từ khóa chính.',
                3
            );
        }
    }

    /**
     * 9. FAQ: 11 điểm.
     */
    protected function checkFaq()
    {
        $headings = $this->extractHeadings();

        $hasFaq = false;

        foreach ($headings as $h) {
            if ($h['tag'] === 'h2') {
                $normalized = self::removeAccents($h['text']);

                if (strpos($normalized, 'cau hoi thuong gap') !== false) {
                    $hasFaq = true;
                    break;
                }
            }
        }

        if ($hasFaq) {
            $this->addCheck(
                'faq',
                'Câu hỏi thường gặp',
                'good',
                'Đã có mục "Câu hỏi thường gặp" trong nội dung.',
                11
            );
        } else {
            $this->addCheck(
                'faq',
                'Câu hỏi thường gặp',
                'bad',
                'Chưa tìm thấy mục "Câu hỏi thường gặp" (thẻ H2) trong nội dung.',
                0
            );
        }
    }

    /**
     * 10. Kết bài: 8 điểm.
     */
    protected function checkClosingParagraph()
    {
        $closingHtml = $this->getContentFromHeading('ket luan');

        if ($closingHtml === null) {
            $this->addCheck(
                'closing_paragraph',
                'Kết luận',
                'bad',
                'Chưa tìm thấy mục "Kết luận" (thẻ H2) trong nội dung.',
                0
            );
            return;
        }

        $closingText = $this->stripHtml($closingHtml);

        if ($this->containsKeyword($closingText)) {
            $this->addCheck(
                'closing_paragraph',
                'Kết luận',
                'good',
                'Đoạn kết luận có chứa từ khóa chính.',
                8
            );
        } else {
            $this->addCheck(
                'closing_paragraph',
                'Kết luận',
                'warning',
                'Đoạn kết luận chưa chứa từ khóa chính.',
                4
            );
        }
    }
}
