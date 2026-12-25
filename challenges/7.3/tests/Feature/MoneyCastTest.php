<?php

namespace Tests\Feature;

use App\Models\Item;
use App\ValueObjects\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Tests\TestCase;

class MoneyCastTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_holds_an_integer(): void
    {
        $item = Item::create([
            'name' => 'Notebook',
            'price' => Money::fromDecimal('12.50'),
        ]);

        $raw = DB::table('items')->where('id', $item->id)->value('price');

        $this->assertSame(1250, (int) $raw);
        $this->assertInstanceOf(Money::class, $item->fresh()->price);
        $this->assertSame(1250, $item->fresh()->price->piasters);
        $this->assertSame('12.50', $item->fresh()->price->toDecimal());
    }

    public function test_exact_arithmetic_0_10_plus_0_20_equals_0_30(): void
    {
        $a = Money::fromDecimal('0.10');
        $b = Money::fromDecimal('0.20');
        $sum = $a->add($b);

        $this->assertSame(30, $sum->piasters);
        $this->assertSame('0.30', $sum->toDecimal());

        $tripled = $sum->multiply(3);
        $this->assertSame(90, $tripled->piasters);
        $this->assertSame('0.90', $tripled->toDecimal());
    }

    public function test_null_stays_null(): void
    {
        $item = Item::create([
            'name' => 'Free Gift',
            'price' => null,
        ]);

        $this->assertNull(DB::table('items')->where('id', $item->id)->value('price'));
        $this->assertNull($item->fresh()->price);
    }

    public function test_wrong_currency_or_type_throws_exception(): void
    {
        $egp = Money::fromPiasters(100, 'EGP');
        $usd = Money::fromPiasters(100, 'USD');

        $this->expectException(InvalidArgumentException::class);
        $egp->add($usd);
    }

    public function test_wrong_type_in_cast_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Item::create([
            'name' => 'Bad Price',
            'price' => '12.50',
        ]);
    }

    public function test_money_object_is_immutable(): void
    {
        $original = Money::fromPiasters(500);
        $added = $original->add(Money::fromPiasters(250));
        $multiplied = $original->multiply(2);

        $this->assertSame(500, $original->piasters);
        $this->assertSame(750, $added->piasters);
        $this->assertSame(1000, $multiplied->piasters);
        $this->assertNotSame($original, $added);
        $this->assertNotSame($original, $multiplied);
    }
}
