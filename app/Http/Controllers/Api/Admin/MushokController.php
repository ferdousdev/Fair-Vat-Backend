<?php

namespace App\Http\Controllers\Api\Admin;

use App\Repositories\BranchRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\MushokRepository;
use Illuminate\Support\Facades\Auth;
class MushokController extends Controller
{
    protected $mushok;
    protected $branch;
    protected $product;

    public function __construct(MushokRepository $mushok, BranchRepository $branch, ProductRepository $product)
    {
        $this->mushok = $mushok;
        $this->branch = $branch;
        $this->product = $product;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function nineOne(Request $request)
    {
        return $this->mushok->nineOne($request);
    }



    // Mushok 6.1
    public function sixOne(Request $request)
    {
        $purchases =  $this->mushok->sixOne($request);        
        return response()->json([
            'status' => true,
            'data' => $purchases,
            'errors' => '', 
            'message' => "Item Purchase Loaded",
        ]);
    }

    // Mushok 6.2
    public function sixTwo(Request $request)
    {
        $purchases =  $this->mushok->sixTwo($request);        
        return response()->json([
            'status' => true,
            'data' => $purchases,
            'errors' => '', 
            'message' => "Mushok Six Two Loaded",
        ]);
    }

    // Mushok 6.2
    public function sixTwoOne(Request $request)
    {
        $purchases =  $this->mushok->sixTwoOne($request);        
        return response()->json([
            'status' => true,
            'data' => $purchases,
            'errors' => '', 
            'message' => "Mushok Six Two One Loaded",
        ]);
    }

     
    //  Sub-form for local Supply (for note 3,4,5,7,10,12,14,18,19,20 and 21)  							
    public function salesSubForm(Request $request)
    {
        $purchases =  $this->mushok->salesSubForm($request);             
        return response()->json([
            'status' => true,
            'data' => $purchases,
            'errors' => '', 
            'message' => "Sales Sub-Form has been Loaded",
        ]);
    }

    //  Sub-form for local Supply (for note 3,4,5,7,10,12,14,18,19,20 and 21)  							
    public function purchaseSubForm(Request $request)
    {
        $purchases =  $this->mushok->purchaseSubForm($request);        
        return response()->json([
            'status' => true,
            'data' => $purchases,
            'errors' => '', 
            'message' => "Purchases Sub-Form has been Loaded",
        ]);
    }

    public function collectVds(Request $request)
    {
        $vat_deposits =  $this->mushok->collectVds($request);
        return response()->json([
            'status' => true,
            'data' => $vat_deposits,
            'errors' => '', 
            'message' => "Purchases Sub-Form has been Loaded",
        ]);
    }

    // NOTE 24 LIST
    public function vdsList(Request $request)
    {
        $vds_list =  $this->mushok->vdsList($request);
        return response()->json([
            'status' => true,
            'data' => $vds_list,
            'errors' => '', 
            'message' => "VDS list has been Loaded",
        ]);
    }

    public function report(Request $request)
    {
        $vds_list =  $this->mushok->report($request);
        return response()->json([
            'status' => true,
            'data' => $vds_list,
            'errors' => '', 
            'message' => "Report has been Loaded",
        ]);
    }

    function upload(Request $request) {
        return $this->mushok->upload($request);
    }

    function sixTen(Request $request) {
        $company_id = $request->company_id? $request->company_id:auth()->user()->company_id;
        return $this->mushok->sixTen($request, $company_id);
    }

    function correction(Request $request) {
        // if (auth()->user()->can('update_mushok')) {
            return $this->mushok->correction($request, auth()->user()->company_id);
        // }else{
        //     return response()->json(
        //         [
        //             'status' => false, 
        //             'data' => [],
        //             'errors' => '', 
        //             'message' => "You have no permission to update the mushok six two"
        //         ]);
        // }
    }
    function correction2(Request $request) {
        // if (auth()->user()->can('update_mushok')) {
            return $this->mushok->correction2($request, auth()->user()->company_id);
        // }else{
        //     return response()->json(
        //         [
        //             'status' => false, 
        //             'data' => [],
        //             'errors' => '', 
        //             'message' => "You have no permission to update the mushok six two"
        //         ]);
        // }
    }

    function correctionMushokProduct(Request $request) {
        // return $request->all();
        $company_id = $request->company_id? $request->company_id:auth()->user()->company_id;
        // if (auth()->user()->can('update_mushok')) {
            return $this->mushok->correctionMushokProduct($request, $company_id);
        // }else{
        //     return response()->json(
        //         [
        //             'status' => false, 
        //             'data' => [],
        //             'errors' => '', 
        //             'message' => "You have no permission to update the mushok six two"
        //         ]);
        // }
    }

    function sixTwoOneSummery(Request $request) {
        $user = auth()->user();
        $report =  $this->mushok->sixTwoOneSummery($request, $user->company_id);
        return response()->json([
            'status' => true,
            'data' => $report,
            'errors' => '', 
            'message' => "Report has been Loaded",
        ]);
    }

    function sixTwoOneSummeryBranch(Request $request) {
        $user = auth()->user();
        $report =  $this->mushok->sixTwoOneSummery($request, $user->company_id);
        return response()->json([
            'status' => true,
            'data' => $report,
            'errors' => '', 
            'message' => "Report has been Loaded",
        ]);
    }

    function productSixTwo(Request $request) {
        $branches = $this->branch->getAll(5);
        return view('admin.order.mushokSixTwo', compact('branches'));
    }

    function productSixTwoPrint(Request $request) {
        // $skus = [
        //     'AS12TW4RYETD00BU',
        //     'AS18TW4RMATD01BU',
        //     'AS22TW4RXBTD00BU',
        //     'AS18TW4RGSKB02DU',
        //     'AS18TZ4RMATD01AU',
        //     'AS22TZ4RXBTD00AU',
        //     'AS12CW4RGRKF01BU',
        //     'AS18CW4RXSKF00AU',
        //     'AS24CW4RBTKF00AU',
        //     'AUC-24TRERJJA2U',
        //     'AUC-36TRERKKA2U',
        //     'AUC-48TRFRQKA2U',
        //     'AUC-60TR6RNKAU',
        //     'AUV-60TR6RNCAU',
        //     '32A4F4',
        //     '43A4F4',
        //     '43A6F3',
        //     '50A6F3',
        //     '55A6F3',
        //     '65A6F3',
        //     '65A6N',
        //     '75A6F3',
        //     '75A6N',
        //     '43U6F3',
        //     '65Q6N',
        //     '75Q6N',
        //     '85Q6N',
        //     '100Q7N',
        //     '100Q7N/BD3',
        //     'WF3S8043BW',
        //     'WF3S9043BT',
        //     'WF3S1043BT',
        //     'WTJA801T',
        //     'WT5J1013DT',
        //     'WTJA8012UT/BD3',
        //     'WTJA8012US/BD3',
        //     'WT5J9513DT/BD3',
        //     'WT5J9513DS/BD3',
        //     'WT5J1013DT/BD3',
        //     'BD189BLK',
        //     'BD189BLU',
        //     'BD240BLK',
        //     'BD240BLU',
        //     'BD189OBLKV',
        //     'BD189OBLUV',
        //     'BD240OBLKV',
        //     'BD240OBLUV',
        //     'RC67WS4OWQ',
        //     'RS67W4NV',
        //     'RS3G558NAB/BD3',
        //     'RS3G558NMB/BD3',
        //     'RS87W44A1SQ/FH',
        //     'RC73WC4A1WR',
        //     'RC68WC4A1IHQ/FH',
        //     'RQ68W42ISQ/FH',
        //     'RQ61W4MSS/BH',
        //     'RD36W42',
        //     'RT42W4AK',
        //     'RD31DC4SHA',
        //     'SC381',
        //     'RT1G236NAB/BD3',
        //     'RT1G236NACR/BD3',
        //     'RT1G236NARB/BD3',
        //     'RT1G236NAMB/BD3',
        //     'RTDG236NASR/BD3',
        //     'RTDG236NADP/BD3',
        //     'RTDG236NAAB/BD3',
        //     'RTDG236NAMB/BD3',
        //     'RT1G276NAB/BD3',
        //     'RT1G276NABM/BD3',
        //     'RT1G276NARB/BD3',
        //     'RT1G276NAMB/BD3',
        //     'RTDG276NAB2/BD3',
        //     'RTDG276NARG/BD3',
        //     'RTDG276NAGS/BD3',
        //     'RTDG276NAFB/BD3',
        //     'RB1G266NAB/BD3',
        //     'RB1G266NADR/BD3',
        //     'RB1G266NARB/BD3',
        //     'RBDG266NARG/BD3',
        //     'RBDG266NAFB/BD3',
        //     'RBDG266NAAR/BD3',
        //     'RB1G266NMB/BD3',
        //     'RB1G266NMBM/BD3',
        //     'RB1G266NMRB/BD3',
        //     'RB1G266NMMB/BD3',
        //     'H20MOBS2H',
        //     'H20MOBS5H',
        //     'H25MOBS5H',
        //     'H26MOBS5HG',
        //     'H28MOBS10HC',
        //     'HMBC2809DSC',
        //     'HBO60201',
        //     'HBO60202',
        //     'H06AFGY1S1',
        //     'H06AFBS2S3',
        //     'HHO60PABL',
        //     'HHO60PASS',
        //     'H15DTG',
        //     'RS3G580NAB/BD3',
        //     'RS3G580NMB/BD3',
        //     'RTDG238NASR/BD3',
        //     'RTDG238NADP/BD3',
        //     'RTDG238NAAB/BD3',
        //     'RTDG238NAMB/BD3',
        //     'RTDG277NAB2/BD3',
        //     'RTDG277NARG/BD3',
        //     'RTDG277NAGS/BD3',
        //     'RTDG277NAFB/BD3',
        //     'RBDG270NARG/BD3',
        //     'RBDG270NAFB/BD3',
        //     'RBDG270NAAR/BD3',
        //     'RT1G238NAB/BD3',
        //     'RT1G238NAMB/BD3',
        //     'RT1G238NACR/BD3',
        //     'RT1G238NARB/BD3',
        //     'RT1G277NAB/BD3',
        //     'RT1G277NAMB/BD3',
        //     'RT1G277NABM/BD3',
        //     'RT1G277NARB/BD3',
        //     'RB1G270NAB/BD3',
        //     'RB1G270NADR/BD3',
        //     'RB1G270NARB/BD3',
        //     'RB1G270NMB/BD3',
        //     'RB1G270NMMB/BD3',
        //     'RB1G270NMBM/BD3',
        //     'RB1G270NMRB/BD3'
        // ];
        // return $skus;
        // return $product;
        // $reports =  $this->mushok->productsSixPrint($request);
        $request['start_date'] = $request->start_date;
        $request['end_date'] = $request->end_date;
        $request['sku'] = $request->sku;
        // if ($request['sku'] !="") {
        //     $this->mushok->correction($request, 5);
        // }
        // foreach ($skus as $key => $value) {
        //     $request['sku'] = $value;
        //     $this->mushok->correction($request, 5);
        // }
        // return "Success";
        // $company_id = 5;
        // $product = $this->product->getBySku("32A4F4", $company_id);
        // return $request;
        $reports =  $this->mushok->productsSixPrint($request, 5);  
        // return $reports;
        // return $reports[13];
        // return $reports[3]->transfer->fromBranch;
        // return $reports[3];
        return view('admin.order.print_mushok', compact('reports'));
    }

    function chakKha() {
        $branches = $this->branch->getAll(5);
        // return $branches;
        return view('admin.order.chak_kha', compact('branches'));
    }

    function chakKhaSearch(Request $request) {
        // return $request->all();
        $branches = $this->branch->getAll(5);
        $request['branch_from'] = 21;
        $sales = $this->mushok->chakKhaSearch($request, 5);
        // return $sales;
        $conpanyInfo = $this->branch->getById(21);
        // return $conpanyInfo;
        // return $transfers[0]->transfer->fromBranch->company;
        // return $transfers[0]->transferItems;
        return view('admin.order.print_chak_kha', compact('branches', 'sales', 'conpanyInfo'));
    }

     /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\Guard
     */
    public function guard()
    {
        return Auth::guard('api');
    }
}
