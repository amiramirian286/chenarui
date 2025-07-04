<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVarietyDetail;
use Illuminate\Http\Request;

class ExcelController extends Controller
{
    public function excel_product()
    {
        return view('excel.index');
    }

    public function excel_export()
    {
        $columnHeader =   
              "نام محصول \ قیمت " . "\t"
            . "شناسه" . "\t"
            . "شناسه سامانه سپید" . "\t"
            . "تعداد در بسته" . "\t"
            . "قیمت اصلی (تومان)" . "\t"
            . "قیمت نهایی با تخفیف (تومان)" . "\t"
            . "موجودی" . "\t";
        $setData  = '';
        $products = Product::all();
        foreach ($products as $product) {
            foreach ($product->product_variety_details as $variety) {
                $rowData =  
                            $product->fa_name . " (" . $variety->variety_detail->title . ")   \t"
                    . '"' . $variety->id . '"' . "\t"
                    . '"' . $variety->sepid_id . '"' . "\t"
                    . '"' . $variety->count . '"' . "\t"
                    . '"' . $variety->price . '"' . "\t"
                    . '"' . $variety->discounted_price . '"' . "\t"
                    . '"' . $variety->stock . '"' . "\t";
                $setData .= trim($rowData) . "\n";
            }
        }

        header("Content-type: application/octet-stream");
        header("Content-Disposition: attachment; filename=لیست محصولات" . date('Y/m/d - H:i') . ".xls");
        header('Content-Transfer-Encoding: binary');
        header("Pragma: no-cache");
        header("Expires: 0");

        echo chr(255) . chr(254) . iconv("UTF-8", "UTF-16LE//IGNORE", $columnHeader . "\n" . $setData . "\n");
    }

    public function excel_import(Request $request)
    {
        $request->validate([
            'excel' => 'required|file|mimes:csv,txt',
        ]);

        
        $csvFile = fopen($request->file('excel')->getRealPath(), 'r');

        fgetcsv($csvFile); 


        $i = 2 ;
        
        $update_all_stocks = ProductVarietyDetail::all();
        foreach($update_all_stocks as $stock){
            $stock->stock = 0;
            $stock->save();
        }
        
        while (($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE) {
            if(isset($getData[1])){
                $id = $getData[1]; 
            }else{
                return redirect()->back()->with('error', 'فرمت فایل نا معتبر می‌باشد.');
            }
            $p_var = ProductVarietyDetail::find($id);
            
            if ($p_var) {
                if($getData[5] >= $getData[4]){
                    return redirect()->back()->with('error', 'در سطر  '.$i.' قیمت با تخفیف بیشتر از قیمت اصلی محصول وارد شده است.');
                }

                if($getData[6] < 1){
                    $stock2 = 0 ;
                }else{
                    $stock2 = $getData[6] ;
                }
            
                $price = (int) $getData[4];
                $p_var->price = $price;
                if (empty($getData[5])) { $p_var->discounted_price = null;}else{$p_var->discounted_price = $getData[5];}
                $p_var->sepid_id = $getData[2] ?: $getData[2];
                $p_var->final_price = $getData[5] ?: $price;
                $p_var->count = $getData[3] ?  $getData[3] : 1 ;
                $p_var->stock = $stock2  ;
                // $p_var->stock = $getData[6] ? $getData[6] : 0 ;

                $p_var->save();
            }
            $i ++;
        }

        fclose($csvFile);

        return redirect()->back()->with('success', 'فایل با موفقیت ایمپورت شد');
    }




    // *********************** Coventor
    public function excelConvertor()
    {
        return view('excel.convert');
    }
    
    public function excelConvertor_get(Request $request)
    {
         $request->validate([
            'excel' => 'required|file|mimes:csv,txt',
        ]);
        
        $csvFile = fopen($request->file('excel')->getRealPath(), 'r');
        fgetcsv($csvFile); 

        $setData  = '';
        while (($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE) {
            // dd($getData);
            $sepid_code = $getData[0]; 
            $stock = $getData[5]; 
            $unit_price = $getData[7]; 
            

            $prodact_variety = ProductVarietyDetail::where('sepid_id', $sepid_code)->first();
            if(!$prodact_variety){
                continue;
            }
            
            $new_price = $unit_price * $prodact_variety->count /10 ; // بخاطر ریال
            $new_stock = floor( $stock / $prodact_variety->count);
            if($new_stock < 1 ){
                $sstck = 0 ;
            }else{
                $sstck = $new_stock ;
            }

            $rowData =  
                        $prodact_variety->product->fa_name . " (" . $prodact_variety->variety_detail->title . ")   \t"
                . '"' . $prodact_variety->id . '"' . "\t"
                . '"' . $prodact_variety->sepid_id . '"' . "\t"
                . '"' . $prodact_variety->count . '"' . "\t"
                . '"' . $new_price . '"' . "\t"
                . '"' . $prodact_variety->discounted_price . '"' . "\t"
                . '"' . $sstck . '"' . "\t";
            $setData .= trim($rowData) . "\n";
            
        }

        fclose($csvFile);

        $columnHeader =   
               "نام محصول \ قیمت " . "\t"
            . "شناسه" . "\t"
            . "شناسه سامانه سپید" . "\t"
            . "تعداد در بسته" . "\t"
            . "قیمت اصلی (تومان)" . "\t"
            . "قیمت نهایی با تخفیف (تومان)" . "\t"
            . "موجودی" . "\t";


        header("Content-type: application/octet-stream");
        header("Content-Disposition: attachment; filename=لیست تبدیل شده محصولات" . date('Y/m/d - H:i') . ".xls");
        header('Content-Transfer-Encoding: binary');
        header("Pragma: no-cache");
        header("Expires: 0");

        echo chr(255) . chr(254) . iconv("UTF-8", "UTF-16LE//IGNORE", $columnHeader . "\n" . $setData . "\n");
        
    }
    
    // public function excelConvertor_export(Request $request)
    // {
    //       // dd('**');
    //       $request->validate([
    //         'excel' => 'required|file|mimes:csv,txt',
    //     ]);
        
    //     $csvFile = fopen($request->file('excel')->getRealPath(), 'r');

    //     fgetcsv($csvFile); 

    //     $i = 1 ;
    //     while (($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE) {
    //         $sepid_code = $getData[0]; 
    //         $stock = $getData[5]; 
    //         $unit_price = $getData[7]; 
    //         // $unit_discount_price = $getData[8]; 
            
    //         // dump($sepid_code, $stock, $unit_price);

    //         $prodact_variety = ProductVarietyDetail::where('sepid_id', $sepid_code)->first();
            
    //         $new_price = $unit_price * $prodact_variety->count;
    //         $new_stock = (int) $stock / $prodact_variety->count;

    //         // dd( $new_price,  $new_stock, $prodact_variety->count);
            

    //         if ($prodact_variety) {
    //               $prodact_variety->stock = $new_price;
    //               $prodact_variety->price = $new_stock;
    //               $prodact_variety->sepid_stock = $stock;
    //               $prodact_variety->save();
    //         }
            
    //         $i ++;
    //     }

    //     fclose($csvFile);

    //     // return redirect()->back()->with('success', 'فایل با موفقیت ایمپورت شد');
    // }

}