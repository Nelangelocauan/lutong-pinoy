<?php
namespace App\Support;
class IngredientLine {
 private static function normalize(string $name):string {$name=mb_strtolower(trim($name));return ['onions'=>'onion','tomatoes'=>'tomato','potatoes'=>'potato','eggplants'=>'eggplant','chilies'=>'chili'][$name]??$name;}
 public static function parse(string $line): array {
  $line=trim($line);
  if(str_contains($line,'|')) {[$name,$amount]=array_map('trim',explode('|',$line,2));return [self::normalize($name),$amount?:null];}
  if(preg_match('/^([\d\/\.]+(?:\s+[\d\/\.]+)?\s*(?:kg|g|ml|l|cups?|tbsp|tsp|cloves?|pieces?|pcs?|stalks?|heads?|cans?|thumbs?|bunch(?:es)?)?\s+)\s*(.+)$/iu',$line,$m)) return [self::normalize(trim($m[2])),trim($m[1])];
  return [self::normalize($line),null];
 }
}
