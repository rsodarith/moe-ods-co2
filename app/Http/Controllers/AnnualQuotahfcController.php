<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
Use App\Models\Aquota;
use App\Models\Quotarequest;
use App\Models\Material;
use App\Models\Comquota;
use App\Models\Customer;
use App\Models\Law;
 use App\Models\Materialrequest ;
 use App\Models\Materialrequestdetail;
use Validator;
class AnnualQuotahfcController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    
     public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:annualquotahfc.view', ['only' => ['index','getdatatables','show', 'showdetail','doubleshow','doubledatatable']]);
        // $this->middleware('permission:annoulquotahfc.update', ['only' => ['edit','update']]);
        $this->middleware('permission:annualquotahfc.create', ['only' => ['assignquota','store', 'exist']]);
    }
    public function index()
    {
        return view('admin.product.annualquotahfc.index');
    }

    public function getRequestQuota(){

         $material_id =  @$_GET['material_id'] ? @$_GET['material_id'] : 1;
         $year =  @$_GET['year'] ? @$_GET['year'] : date('Y');

         DB::statement('set @rownum=0');
         $Result = Quotarequest::join('customers', 'quotarequests.customer_id','=','customers.id')
                ->join('quotarequestdetails', 'quotarequests.id','=','quotarequestdetails.quotarequest_id')
                ->select( DB::raw('@rownum  := @rownum  + 1 AS rownum'),'quotarequestdetails.material_id',DB::raw('sum(quotarequestdetails.amount) AS total')  ,'customers.company_name' ,'customers.id'  )
                ->groupBy('quotarequestdetails.material_id','quotarequests.year', 'customers.company_name','customers.id' )              
                ->where('quotarequestdetails.material_id', $material_id)
                ->where('quotarequests.year', $year)
                ->get();
         return json_encode($Result);

    }

    public function getdatatables()
    {
		      // --   LEFT join `materials` on `materials`.`id` = `comquotas`.`material_id`
		      //       -- materials.type=2 AND materials.quota_status=1 AND
        
        $sql = "SELECT Quota.substance, Quota.id , Quota.gwp , Quota.year,  IFNULL(Imported.imported,0) as imported ,IFNULL(Quota.total_amount,0) AS  total_amount , IFNULL(Quota.total_gwp_amount,0) AS   total_gwp_amount , Quota.material_id
         FROM 
            
            ( select  aquotas.id,materials.gwp,aquotas.year,sum(comquotas.amount) as total_amount,
			  aquotas.amount as total_gwp_amount, substance ,aquotas.material_id
              FROM `aquotas` 
              LEFT join `comquotas` on `aquotas`.`id` = `comquotas`.`aquota_id`
    		  LEFT join `materials` on `materials`.`id` = `aquotas`.`material_id` 
              WHERE materials.type=2  
              GROUP BY aquotas.id,aquotas.amount,aquotas.year
             )  AS Quota

          LEFT JOIN 
            ( 
				 select IFNULL(sum(materialrequestdetails.quantity) ,0 ) as imported ,year(materialrequests.created_at) as year , materialrequestdetails.material_id 
            from   `materialrequests`
            inner join `materialrequestdetails`   on `materialrequestdetails`.`materialrequest_id` = `materialrequests`.`id` 

            where  `materialrequests`.`import_status` > 1
            group by  materialrequestdetails.material_id  ,year(materialrequests.created_at)  ) AS Imported 
            ON  Quota.`year` = Imported.`year`  AND  Quota.material_id =Imported.material_id ";
            
             $Aquota=DB::select($sql);
       
        return datatables($Aquota)->toJson();
    }

    public function assignquota()
    {
        $materils=Material::select('com_name','id','odp','gwp','substance')->where('type','2')->where('status','1')->get();
        
        return view('admin.product.annualquotahfc.assignquota', compact('materils') );
    }

     public function detailrequest(Request $request){
        if(!empty($request->use_year)){
            $sql = "SELECT
                c.company_name,m.com_name,
                COALESCE(SUM(qdetail.amount),0) as request
            FROM
                quotarequestdetails qdetail
                INNER JOIN quotarequests quota ON quota.id = qdetail.quotarequest_id
                INNER JOIN materials m ON m.id= qdetail.material_id
                INNER JOIN customers c ON c.id=quota.customer_id
            WHERE quota.year = ".$request->use_year."
            AND qdetail.type=2 
            GROUP BY c.id, m.com_name ";
            if(count(DB::select($sql)) > 0){
                return DB::select($sql);
            }else{
                return '';
            }

        }
        return [];
    }
   
    public function create()
    {
                
    }

    public function store(Request $request)
    {

                if ($this->exist($request->substance,$request->year)) {
                   
                     return \Redirect::back()->with('danger', 'HFCs for selected year have already exists ')->withInput();
                }
                $validatedData = $request->validate([
                    // 'quota_decided' => 'required',
                    'year'=> 'required',
                ]);

                $aquota = new Aquota();
                $aquota->amount = $request->quota_decided ? $request->quota_decided*1000 : 0;
                $aquota->material_id = $request->substance;
                $aquota->year        = $request->year;
                //$aquota->type        = 2;
                $aquota->gwp_ton = $request->gwp_kg == ""? 0 : $request->gwp_kg;
				//$request->quota_decided ? $request->quota_decided ; 
				//$request->gwp_kg == ""? 0 : $request->gwp_kg;
                $aquota->odp_ton = 0;//$request->odp_kg == ""? 0 : $request->odp_kg ;
                $aquota->odp_kg = 0; //$request->odp_co2eg ? $request->odp_co2eg : 0;
                $aquota->odp_mp = $request->quota_decided ? $request->quota_decided : 0;
                if ($aquota->save()){
                 
                  return redirect()->action([\App\Http\Controllers\AnnualQuotahfcController::class, 'index'])->with('success', 'Quota Assign successfully !!');
                } 
               // return back()->with('success','Save successfully');
              
            // }
    }

    public function show($id)
    {
        
         $Aquota=DB::table('aquotas')
                ->join('materials','materials.id','=','aquotas.material_id')
                ->select('aquotas.id','aquotas.year','materials.substance')
                ->where('aquotas.id',$id)
                ->first();

 //        $Aquota=Aquota::find($id);
 // $materils=Material::select('substance','id')->get();
		return view('admin.product.annualquotahfc.show',compact('Aquota' ));

    }

    public function showdetail()
    {

         $sql = "SELECT Quota.id , Quota.amount , Quota.year,  IFNULL(Imported.imported,0) as imported ,IFNULL(Quota.total_amount,0) AS  total_amount

         FROM 
            
            ( select  aquotas.id,aquotas.amount,aquotas.year,sum(comquotas.amount) as total_amount
            from `aquotas` 
            LEFT join `comquotas` on `aquotas`.`id` = `comquotas`.`aquota_id`
          --   LEFT join `materials` on `materials`.`id` = `comquotas`.`material_id` 
            WHERE 
            -- materials.type=2 AND materials.quota_status=1 AND 
            aquotas.type=2 AND aquotas.material_id = 0 AND aquotas.id =  " .$_GET['id'] ."   
            group by aquotas.id,aquotas.amount,aquotas.year
               ) 
            AS Quota

            LEFT JOIN 
            (  select IFNULL(sum(materialrequestdetails.quantity) ,0 ) as imported ,year(materialrequests.created_at) as year , com_name
            from   `materialrequests`
            inner join `materialrequestdetails`   on `materialrequestdetails`.`materialrequest_id` = `materialrequests`.`id` 

            where  `materialrequests`.`import_status` > 1 
            AND year(materialrequests.created_at) =  " .$_GET['year'] ." 
            group by com_name, year(materialrequests.created_at)  ) AS Imported 
            ON  Quota.`year` = Imported.`year`  ";
       
             $Aquota=DB::select($sql);
             return datatables($Aquota)->toJson();

    }

    //doubleshow

    public function doubleshow($cid,$mid)
    {
       $materils=Material::find($mid);
       $customers=Customer::find($cid);
       
        return view('admin.product.annualquotahfc.doubleshow',compact('materils','customers'));
    }

    public function doubledatatable()
    {
          $sqls = "  select materialrequestdetails.quantity ,materialrequests.customer_id, materialrequestdetails.material_id , import_date , materials.com_name , materialrequests.id, year(materialrequests.created_at) as year , materialrequests.import_status  ,materialrequests.request_no
            from   `materialrequests`
            inner join `materialrequestdetails`   on `materialrequestdetails`.`materialrequest_id` = `materialrequests`.`id` 
            inner join `materials` on `materials`.`id` = materialrequestdetails.material_id 
            inner join `customers` on `customers`.`id` = materialrequests.customer_id 
            where materialrequestdetails.material_id = ".$_GET['mid']." and `materialrequests`.`import_status` > 1 AND 
             materialrequests.customer_id =  " .$_GET['cid'];
            
             $Aquota=DB::select($sqls);
             return datatables($Aquota)->toJson();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // $aquotas = Aquota::find($id);
        /*$year = $aquotas->year;
        $material_id = $aquotas->material_id;
        DB::statement('set @rownum=0');
        $customers = Quotarequest::join('customers', 'quotarequests.customer_id','=','customers.id')
                ->join('quotarequestdetails', 'quotarequests.id','=','quotarequestdetails.quotarequest_id')
             
                ->select( DB::raw('@rownum  := @rownum  + 1 AS rownum'),'quotarequestdetails.material_id',DB::raw('sum(quotarequestdetails.amount) AS total')  ,'customers.company_name' ,'customers.id'  )
                ->groupBy('quotarequestdetails.material_id','quotarequests.year', 'customers.company_name','customers.id' )              
                ->where('quotarequestdetails.material_id', $material_id)
                ->where('quotarequests.year', $year)
                ->get();
                */
        // $customer=Customer::select('company_name','id')->get();
        $sql = "select  aquotas.id,aquotas.gwp_ton,aquotas.year,sum(comquotas.amount) as total_amount, materials.substance ,
				aquotas.amount , aquotas.odp_mp , materials.gwp
            from `aquotas` 
            LEFT join `comquotas` on `aquotas`.`id` = `comquotas`.`aquota_id`
            LEFT JOIN materials ON aquotas.material_id = materials.id
            WHERE  aquotas.id = $id
            group by aquotas.id,aquotas.amount,aquotas.year   ";
        $aquotas = DB::select($sql);
        return view('admin.product.annualquotahfc.edit', compact('aquotas'));
    }

   
    public function update(Request $request, $id)
    {
            $aquotas = Aquota::find($id);
            // $aquotas->amount = $request->input('avaliable');
            $aquotas->amount = $request->quota_decided ? $request->quota_decided*1000 : 0;
            $aquotas->gwp_ton = $request->gwp_kg == "" ? 0 : $request->gwp_kg;
            // $quotas->odp_ton = $request->odp_kg == ""? 0 : $request->odp_kg;
//             $aquotas->odp_kg = $request->odp_co2eg ? $request->odp_co2eg : 0;
            $aquotas->odp_mp = $request->quota_decided ? $request->quota_decided : 0;
             $aquotas->save();
             /* foreach($request->input('customer_id') as $index=>$value){
                    $aquotas->comquotas()->updateOrCreate(
                        ['customer_id' => $value],
                        [ 'amount' => $request->qty[$index] , 'customer_id' => $value ]
                    );
                }
            */
           return redirect()->action([\App\Http\Controllers\AnnualQuotahfcController::class, 'index'])->with('success', 'Quota Assign successfully !!');

    }




    public function exist($material_id,$year)
    {
        if (Aquota::where(['material_id'=>$material_id,'year'=>$year])->exists()) {
            return true; 
        }else{
            return false;
        }
    }

    public function quotacompany(){
            return view('admin.product.annualquotahfc.quotacompany');
    }

    public function quotacompanydata(){
         $quota = Aquota::join('comquotas','aquotas.id', '=', 'comquotas.aquota_id')
                 ->join('customers','comquotas.customer_id','=','customers.id')
                 ->select('company_name','aquotas.year', DB::raw('sum(comquotas.amount) AS Total'),'customer_id' )
                 ->groupBy('comquotas.customer_id','aquotas.year')
                 ->get();
                  return datatables($quota)->toJson();
    }

    public function detail($id,$year){

        $customers=Customer::find($id);
        $law = Law::find(1);
        $quota = Aquota::join('comquotas','aquotas.id', '=', 'comquotas.aquota_id')
                 //->join('customers','comquotas.customer_id','=','customers.id')
                 ->where('comquotas.customer_id', $id)          
                 ->where('year',$year)
                 ->join('materials','materials.id','=','aquotas.material_id')
                 ->get();
        $year_show =  $this->convert_to_kh_number($year);
        return view('admin.product.annualquotahfc.detail',compact('quota','customers','law','year_show','year'));
    }

     public function print($id,$year){

        $customers=Customer::find($id);
        $law = Law::find(1);
        $quota = Aquota::join('comquotas','aquotas.id', '=', 'comquotas.aquota_id')
                 //->join('customers','comquotas.customer_id','=','customers.id')
                 ->where('comquotas.customer_id', $id)          
                 ->where('year',$year)
                 ->join('materials','materials.id','=','aquotas.material_id')
                 ->get();
        $year_show =  $this->convert_to_kh_number($year);
        return view('admin.product.annualquotahfc.print',compact('quota','customers','law','year_show'));
    }

    private function convert_to_kh_number($string) {
   // $num = range(0, 9);
    $eng = ['1', '2', '3', '4', '5', '6', '7', '8', '9','0'];
    $kh = ['១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩', '០'];

    
    $persianNumbersOnly = str_replace($eng, $kh, $string);

    return $persianNumbersOnly;
}
}
