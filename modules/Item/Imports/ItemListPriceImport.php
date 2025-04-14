<?php

namespace Modules\Item\Imports;

use App\Models\Tenant\Item;
use App\Models\Tenant\Warehouse;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Modules\Item\Models\Category;
use Modules\Item\Models\Brand;
use App\Models\Tenant\ItemUnitType;
use Exception;

class ItemListPriceImport implements ToCollection
{
    use Importable;

    protected $data;
    private $update;

    public function collection(Collection $rows)
    {
            $total = count($rows);
            $registered = 0;
            unset($rows[0]);

            foreach ($rows as $row)
            {
                $internal_id = ($row[0])?:null;
                $description = $row[1];
                $unit_type_id = $row[2];
                $factor = $row[3];
                $price1 = $row[4];
                $price2 = $row[5];
                $price3 = $row[6];
                $price_default = $row[7];
 
                // dd($rows);

                $item = null;

                // Se va agregar un nuevo campo para que coloque el indice del creacion
                if ($this->update) {
                    $index_prices = $row[8] ?  $row[8]: 0;

                    // dd($index_prices);
                    $item = Item::where('internal_id', $internal_id)
                                    ->first();
                    $item_unit_type = ItemUnitType::where('item_id', $item->id)
                                                    // ->whereDescription($description)
                                                    ->get();

                                            
                    // dd($item_unit_type->count());
                    
                    if ($item_unit_type->count() == 0) {
                        throw new Exception("No existe precios en este producto", 1);
                    } else {
                        $values_updates = [
                                'description' => $description,
                                'unit_type_id' => $unit_type_id,
                                'quantity_unit' => $factor,
                                'price1' => $price1,
                                'price2' => $price2,
                                'price3' => $price3,
                                'price_default' => $price_default,
                        ];
                        $item_unit_type->each(function($item, $key) use($index_prices, $values_updates){
                            // dd($index_prices);
                            if (($key + 1) == $index_prices) {
                                $item->update($values_updates);
                            }
                        });
                    }
                    
                } else {
                    if($internal_id) {
                        $item = Item::where('internal_id', $internal_id)
                                        ->first();
                    }

                    if($item) {
                        
                        $item_unit_type = ItemUnitType::where('item_id', $item->id)
                                                        ->whereDescription($description)
                                                        ->first();

                        // dd($item_unit_type->toArray());

                        if(!$item_unit_type){

                            $item->item_unit_types()->create([
        
                                'description' => $description,
                                'unit_type_id' => $unit_type_id,
                                'quantity_unit' => $factor,
                                'price1' => $price1,
                                'price2' => $price2,
                                'price3' => $price3,
                                'price_default' => $price_default,
        
                            ]);

                        }

                        $registered += 1;

                    } 

                }


            }


            $this->data = compact('total', 'registered');
    }

    public function getData()
    {
        return $this->data;
    }

    public function setUpdateListPrice($value) 
    {
        $this->update = $value;
    }
}
