<?php
/*
 * Gemaakt: Yassin Ghalit
 * Date:22-04
 * instructie OOP
 */

class Auto{
   // properties(eigenschapen van een auto)
    public $merk;
    public $kleur;
    public $bouwjaar;
    //consructie word automatich uitvoerd bij het maken van een object
    public function __construct($merk,$kleur,$bouwjaar)
    {
        $this->merk=$merk;
        $this->kleur=$kleur;
        $this->bouwjaar=$bouwjaar;
    }
    //functie binnen class > method
    public  function toonInfo() {
        return $this->merk . "," . $this->kleur . "," . $this->bouwjaar;
    }





}

$auto1 = new Auto("BMW","rood",2007);
$auto2 = new Auto("Fiat","wit",2023);
$auto3 = new Auto("Audi","groen",2020);

echo $auto1->toonInfo();

$autos = [$auto1,$auto2,$auto3];

foreach ($autos as $auto){
    echo $auto->toonInfo();
    echo "<br>";
}
