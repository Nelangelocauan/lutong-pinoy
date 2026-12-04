<?php
namespace Tests\Unit;
use App\Support\IngredientLine;
use PHPUnit\Framework\TestCase;
class IngredientLineTest extends TestCase {
 public function test_ingredient_quantity_and_name():void {$this->assertSame(['garlic','4 cloves'],IngredientLine::parse('4 cloves garlic'));$this->assertSame(['onion','2'],IngredientLine::parse('2 onions'));$this->assertSame(['soy sauce','1/4 cup'],IngredientLine::parse('soy sauce | 1/4 cup'));}
}
