<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\LegacyBoxOfficeService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LegacyBoxOfficeServiceTest extends TestCase
{
    private LegacyBoxOfficeService $service;

    protected function setUp(): void
    {
        $this->service = new LegacyBoxOfficeService();
    }

    #[DataProvider('badgeProvider')]
    public function testFormatBadge(array $entry, string $expected): void
    {
        $this->assertSame($expected, $this->service->formatBadge($entry));
    }

    public static function badgeProvider(): array
    {
        return [
            'tag normal' => [['title' => 'Inception', 'tag' => 'imax'], '[IMAX] Inception'],
            'tag avec espaces' => [['title' => 'Parasite', 'tag' => ' vo '], '[VO] Parasite'],
            'tag vide' => [['title' => 'X', 'tag' => ''], '[STANDARD] X'],
            'tag espaces seuls' => [['title' => 'X', 'tag' => '   '], '[STANDARD] X'],
            'tag absent' => [['title' => 'X'], '[STANDARD] X'],
            'tag null' => [['title' => 'X', 'tag' => null], '[STANDARD] X'],
        ];
    }

    #[DataProvider('averageProvider')]
    public function testCalculateAverageRating(array $ratings, float $expected): void
    {
        $this->assertSame($expected, $this->service->calculateAverageRating($ratings));
    }

    public static function averageProvider(): array
    {
        return [
            'arrondi' => [[5, 4, 5], 4.7],
            'null ignoré' => [[4, null, 2], 3.0],
            'liste vide' => [[], 0.0],
            'que des null' => [[null, null], 0.0],
            'zéro compte' => [[0, 4], 2.0],
        ];
    }

    #[DataProvider('priceProvider')]
    public function testCalculateTicketPrice(int $age, bool $member, float $expected): void
    {
        $this->assertSame($expected, $this->service->calculateTicketPrice(12.0, $age, $member));
    }

    public static function priceProvider(): array
    {
        return [
            'adulte' => [30, false, 12.0],
            'limite 17 ans' => [17, false, 9.0],
            'limite 18 ans' => [18, false, 12.0],
            'limite 64 ans' => [64, false, 12.0],
            'limite 65 ans' => [65, false, 9.0],
            'adulte membre' => [30, true, 9.6],
            'étudiant membre' => [16, true, 7.2],
            'senior membre' => [65, true, 7.2],
        ];
    }
}