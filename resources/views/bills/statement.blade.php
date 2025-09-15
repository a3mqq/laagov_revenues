@extends('layouts.a4')
@section('title', 'كشف حساب رسوم هبوط ووقف الطائرات')
@php $without_logo=1; $inv_page=1 @endphp
@php
$landingBills = $invoice->landingBills;
$pages_count = ceil($landingBills->count() / 10);
$total_landing_fee = $invoice->landingBills->sum('landing_fee');
$total_navigation_fee =  $invoice->landingBills->sum('navigation_fee');
$total_waiting_fee = $invoice->landingBills->sum('waiting_fee');
$total_overnight_fee = $invoice->landingBills->sum('overnight_fee');
$total_sky_walk_fee =  $invoice->landingBills->sum('sky_walk_fee') + $invoice->landingBills->sum('sky_walk_power_fee') + $invoice->landingBills->sum('parking_fee') + $invoice->landingBills->sum('vip_parking_fee');
$total_runway_coordination_fee = $invoice->landingBills->sum('runway_coordination_fee');
$total_firefighting_service_fee = $invoice->landingBills->sum('firefighting_service_fee');
$total_ground_guidance_service_Fee = $invoice->landingBills->sum('ground_guidance_service_Fee');
$total_total = $total_landing_fee + $total_navigation_fee + $total_waiting_fee + $total_overnight_fee + $total_sky_walk_fee + $total_runway_coordination_fee + $total_firefighting_service_fee + $total_ground_guidance_service_Fee;
$calc_stamp = ((float) $total_total * (5 / 1000) );
$total_stamp = $invoice->landingBills->sum('stamp_fee');
$total_full_total = $invoice->landingBills->sum('full_total');
@endphp
@php
$index = 1;
@endphp
@for ($i = 0; $i < $pages_count; $i++)
@php
    $current_bills = $invoice->landingBills->chunk(10)[$i];
@endphp
<section class="sheet padding-5mm" dir="rtl" id="app">
    <div style="border: 1px solid #aaaa;padding: 21px;width: 100%;height: 100%;">
        @if(!isset($without_logo))
        <div>
            <img src="{{asset('/assets/images/logo-primary.svg')}}" width="200" />
        </div>
        <div class="" style="position: absolute; left: 436px;">
            <h5 class="text-center h5" style="font-weight: bold;">دولة ليبيا</h5>
            <h5 class="text-center h5" style="font-weight: bold;">وزارة المواصلات</h5>
            <h5 class="text-center h5" style="font-weight: bold;">مصلحة المطارات </h5>
        </div>
        @endif
        <table style="width:100% !important">
            <thead class="text-right">
                <tr class="text-right">
                    <td class="text-right">
                        <small>المطار : {{$invoice->airport->name}} - {{$invoice->airport->icao}}</small> <br />
                        <small>شركة الطيران : {{ $invoice->flightCompany->name }} - {{ $invoice->flightCompany->code }} </small>
                        <br />
                        <small>التاريخ : {{ date('Y-m-d') }}</small> /
                        <small>المستخدم : {{ Auth::user()->name }}</small>
                        <small>
                            <p class="text-right" style="margin-top: 20px;">
                                رقم الفاتورة {{ $invoice->id }} Invoice
                                No
                            </p>
                        </small>
                        <br/>
                    </td>
                    <td class="text-center">

                        <div class="text-center">
                            <img style="position: absolute;
                            top: 40px;
                            left: 481px;" src="{{ asset('/assets/images/logo-primary.svg') }}" width="160" /> <br>
                           <div  style="    position: absolute;
                           left: 436px;
                           top: 80px;">
                            <small>دولة ليبيا</small><br />
                            <small>وزارة المواصلات والنقل</small><br />
                            <small>مصلحة المطارات</small><br />
                            <small>كشف حساب رسوم هبوط ووقوف الطائرات</small>
                           </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2">
                        <small>من تاريخ : {{ date('Y-m-d', strtotime($invoice->from_date)) }} </small> -- 
                        <small>إلى تاريخ : {{ date('Y-m-d', strtotime($invoice->to_date)) }} </small> 
                    </td>
                </tr>
            </thead>
        </table>
        <hr>
        <table class="printable-table" dir="rtl">
            <thead>
                <tr class="small">
                    <th>#</th>
                    <th>إشاري</th>
                    <th> تاريخ الوصول </th>
                    <th>علامة التسجيل <br /> REG</th>
                    <th>الطراز <br /> TYPE </th>
                    <th>الوصول <br /> A.T.A</th>
                    <th>الإقلاع <br /> A.T.D </th>
                    <th>مدة المكوث <br /> P.O.S</th>
                    <th>تاريخ الإقلاع <br /> D.O.D</th>
                    <th>ر/ الهبوط <br /> LANDING</th>
                    <th>م/ خدمات <br /> NAV.S</th>
                    <th>ر/ الإنتظار <br /> WAITING </th>
                    <th>ر/ الإيواء <br /> OVERNIGHT </th>
                    <th>أستعمال المحطة الارضية والجسور والطاقة ورجال الأعمال <br /> Station+SkyWalk + SkyWalk</th>
                    <th>ر/ المطافي <br /> CAR BOLWING</th>
                    <th>ر/ الإرشاد <br /> FOLLOW ME </th>
                </tr>
            </thead>
            <tbody>
                
                @foreach ($current_bills as $bill)
                    <tr class="small">
                        <td>{{$index++}}</td>
                        <td>{{ $bill->id }}</td>
                        <td style="padding: 0">{{ $bill->departure_time }}</td>
                        @if ($bill->type == "payment")
                        <td>{{ $bill->airplane_name }}</td>
                            <td>{{ $bill->airplane_model_name }}</td>
                            @else 
                            <td>{{ $bill->airplane ? $bill->airplane->registration_id : '' }} <br/> @if($bill->rented) <span class="badge badge-danger font-weight-bold">RENTED</span> @endif </td>
                            <td>{{ $bill->airplane ? $bill->airplane->airplane_model->name : '' }}</td>
                        @endif
                        <td style="padding: 0"><span dir="ltr">{{date('H:i', strtotime($bill->departure_hour . ":" . $bill->departure_minute))}}</span> </td>
                        <td style="padding: 0"> <span dir="ltr">{{date('H:i', strtotime($bill->arrival_hour . ":" . $bill->arrival_minute))}}</span> </td>
                        <td dir="ltr">{{ $bill->total_hours . ' : ' . $bill->total_minutes }}</td>
                        <td>{{ $bill->arrival_time }}</td>
                        <td>{{ number_format($bill->landing_fee, 2) }}</td>
                        <td>{{ number_format($bill->navigation_fee, 2) }}</td>
                        <td>{{ number_format($bill->waiting_fee, 2) }}</td>
                        <td>{{ number_format($bill->overnight_fee, 2) }}</td>
                        <td>{{ number_format($bill->sky_walk_fee + $bill->sky_walk_power_fee + $bill->day_light_fee + $bill->parking_fee + $bill->vip_parking_fee + $bill->skyWalkFee_fee, 2) }}
                        </td>
                        <td>{{ number_format($bill->firefighting_service_fee, 2) }}</td>
                        <td>{{ number_format($bill->ground_guidance_service_Fee, 2) }}</td>
                    </tr>
                @endforeach
                @if ($i == $pages_count - 1)
                <tr class="small">
                    <th colspan="9" class="no-border">الاجماليات</th>
                    <td>{{$invoice->landingBills->sum('landing_fee')}}</td>
                    <td>{{$invoice->landingBills->sum('navigation_fee')}}</td>
                    <td>{{$invoice->landingBills->sum('waiting_fee')}}</td>
                    <td>{{$invoice->landingBills->sum('overnight_fee')}}</td>
                    <td>{{$invoice->landingBills->sum('sky_walk_fee') + $invoice->landingBills->sum('sky_walk_power_fee') + $invoice->landingBills->sum('parking_fee') + $invoice->landingBills->sum('vip_parking_fee')}}</td>
                    <td>{{$invoice->landingBills->sum('firefighting_service_fee')}}</td>
                    <td>{{$invoice->landingBills->sum('ground_guidance_service_Fee')}}</td>
                </tr>
                @endif
            </tbody>
        </table>
        @if ($i == $pages_count - 1)
            <div class="row">
                <div class="col-print-8 text-center p-3">
                    <div class="text-center font-weight-bold">
                        الإجمالي بالحروف :
                        <span class="toArabicWords" id="toArabicWords" data-number="{{$total_total + ceil(ceil($total_total * 0.005) * 2) / 2}}">
                            
                        </span>
                        <br>
                    </div>
                    <div class="text-right">
                        - تعتبر هذه الفاتورة مستحقة الدفع في مدة 15 يوم من تاريخ الاستلام ولا يعتد بأي ملاحظة ترد بعد مضي 15 يوم من تاريخ الفاتورة
                    </div>
                </div>
                <div class="col-print-4 text-center p-3">
                    <div class="text-right">
                        <table class="printable-table2">
                            <thead>
                                <tr>
                                    <th class="text-right">المجموعة</th>
                                    <td class="text-right" >{{ number_format($total_total, 2) }}</td>
                                </tr>
                                <tr>
                                    <th class="text-right">رسوم الدمغة</th>
                                    <td class="text-right">{{ number_format(ceil(ceil($total_total * 0.005) * 2) / 2, 2)  }}</td>
                                </tr>
                                <tr>
                                    <th class="text-right">الإجمالي</th>
                                    <td>{{ number_format($total_total + ceil(ceil($total_total * 0.005) * 2) / 2, 2)}}</td>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <p class="text-center" style="text-align: right !important;
            margin-top: -37px;
            margin-right: 30px;">
                اسم وتوقيع معد الكشف : <br>
                ...................{{ auth()->user()->name }}...................
               </p>
            @endif
    </div>
</section>

@endfor
<script>
          let total = parseFloat(document.getElementById('stamp').dataset.total);
          let stampPercent = (5 / 1000) * total;
          let limition = Math.floor(stampPercent * 100) / 100;
          let number = limition.toFixed(3).split(".");
          let final = 0;
          if (number[1] >= 5) {
            final = (parseInt(number[0]) + 1).toFixed() + "." + "0";
          } else {
            final = number[0] + "." + "5";
          }
    
          console.log(total);
          document.getElementById('stamp').innerHTML =  parseFloat(final).toFixed(2);
          document.getElementById('grand_total').innerHTML = parseFloat(document.getElementById('stamp').innerHTML) + parseFloat(total); 

    </script>
<script>
function toArabic(number) {
    let Textnumber = parseFloat(number).toFixed(3);
    Textnumber = number.toString().split(".");
}

/*********************************************************************
* @function      : tafqeet(Number, ISO_code, [{options}])
* @purpose       : Converts Currency Values to Full Arabic Words
* @version       : 2.00
* @author        : Mohsen Alyafei
* @date          : 04 March 2022
* @Licence       : MIT
* @param         : {Number} Numeric (required)
* @param         : {code} 3-letter ISO Currency Code
* @param         : [{options}] 3 Options passed as object {name:value} as follows:
*                  {comma:'on'}      : Insert comma between triplet words.
*                  {legal: 'on'}     : Uses legal mode
*                  {format: 'short'} : Uses fractions for any decimal part.
* @returns       : {string} The wordified number string in Arabic.
*
**********************************************************************/
function tafqeet(numIn=0, code, op={}){
let iso=tafqeetISOList[code];if(!iso)throw new Error("Currency code not in the list!");
let arr=(numIn+="").split((0.1).toLocaleString().substring(1,2)),
out=nToW(arr[0],iso.uGender=="female",op,[iso.uSingle,iso.uDouble,iso.uPlural]),
frc=arr[1]?(arr[1]+"000").substring(0,iso.fraction):0;
if (frc !=0){out+="، و"+(op.format=="short"?frc+"/1"+"0".repeat(+iso.fraction)+" "+iso.uSingle:
nToW(frc,iso.sGender=="female",op,[iso.sSingle,iso.sDouble,iso.sPlural]));}
return out;

function nToW(numIn=0,fm,{comma,legal}={},names){
if(numIn==0)return"صفر "+iso.uSingle;
let tS=[,"ألف","مليون","مليار","ترليون","كوادرليون","كوينتليون","سكستليون"],tM=["","واحد","اثنان","ثلاثة","أربعة","خمسة","ستة","سبعة","ثمانية","تسعة","عشرة"],tF=["","واحدة","اثنتان","ثلاث","أربع","خمس","ست","سبع","ثمان","تسع","عشر"],
num=(numIn+=""),tU=[...tM],t11=[...tM],out="",n99,SpWa=" و",miah="مائة",
last=~~(((numIn="0".repeat(numIn.length*2%3)+numIn).replace(/0+$/g,"").length+2)/3)-1;
t11[0]="عشر";t11[1]="أحد";t11[2]="اثنا";
numIn.match(/.{3}/g).forEach((n,i)=>+n&&(out+=do999(numIn.length/3-i-1,n,i==last),i!==last&&(out+=(comma=='on'?"،":"")+SpWa)));
let sub=" "+names[0],n=+(num+"").slice(-2);if(n>10)sub=" "+tanween(names[0]);else if(n>2)sub=" "+names[2];
else if(n>0)sub=names[n-1]+" "+(fm?tF[n]:tM[n]);
return out+sub;

function tanween(n,a=n.split` `,L=a.length-1){
const strTF=(str,l=str.slice(-1),o=str+"ًا")=>{return"ا"==l?o=str.slice(0,-1)+"ًا":"ة"==l&&(o=str+"ً"),o;};
for(let i=0;i<=L;i++)if(!i||i==L)a[i]=strTF(a[i]);return a.join` `;}

function do999(sPos,num,last){
let scale=tS[sPos],n100=~~(num/100),nU=(n99=num%100)%10,n10=~~(n99/10),w100="",w99="",e8=(nU==8&&fm&&!scale)?"ي":"";
if (fm&&!scale){[tU,t11,t11[0],t11[1],t11[2]]=[[...tF],[...tF],"عشرة","إحدى","اثنتا"];if(n99>20)tU[1]="إحدى";}
if(n100){if(n100>2)w100=tF[n100]+miah;else if(n100==1)w100=miah;else w100=miah.slice(0,-1)+(!n99||legal=="on"?"تا":"تان");}
if(n99>19)w99=tU[nU]+(nU?SpWa:"")+(n10==2?"عشر":tF[n10])+"ون";
else if(n99>10)w99=t11[nU]+e8+" "+t11[0];else if(n99>2)w99=tU[n99]+e8;let nW=w100+(n100 && n99?SpWa:"")+w99;
if(!scale)return nW;if(!n99)return nW+" "+scale;if(n99>2)return nW+" "+(n99>10?scale+(last?"":"ًا")
:(sPos<3?[,"آلاف","ملايين"][sPos]:tS[sPos]+"ات"));nW=(n100?w100+((legal=="on"&&n99<3)?" "+scale:"")+SpWa:"")+scale;
return(n99==1)?nW:nW+(last?"ا":"ان");}}}
//=====================================================================







//==================== Common ISO Currency List in Arabic ===============
let tafqeetISOList={
AED:{uSingle :"درهم إماراتي",uDouble:"درهمان إماراتيان",uPlural:"دراهم إماراتية",uGender:"male",
 sSingle :"فلس",sDouble:"فلسان",sPlural:"فلوس",sGender:"male",fraction:2},

BHD:{uSingle :"دينار بحريني",uDouble:"ديناران بحرينيان",uPlural:"دنانير بحرينية",uGender:"male",
 sSingle :"فلس",sDouble:"فلسان",sPlural:"فلوس",sGender:"male",fraction:3},

EGP:{uSingle :"جنيه مصري",uDouble:"جنيهان مصريان",uPlural:"جنيهات مصرية",uGender:"male",
 sSingle :"قرش",sDouble:"قرشان",sPlural:"قروش",sGender:"male",fraction:2},

EUR:{uSingle :"يورو",uDouble:"يوروان",uPlural:"يوروات",uGender:"male",
 sSingle:"سنت",sDouble:"سنتان",sPlural:"سنتات",sGender:"male",fraction:2},

GBP:{uSingle :"جنيه إسترليني",uDouble:"جنيهان إسترلينيان",uPlural:"جنيهات إسترلينية",uGender:"male",
 sSingle :"بنس",sDouble:"بنسان",sPlural:"بنسات",sGender:"male",fraction:2},

INR:{uSingle :"روبية هندية",uDouble:"روبيتان هنديتان",uPlural:"روبيات هندية",uGender:"female",
 sSingle :"بيسة",sDouble:"بيستان",sPlural:"بيسات",sGender:"female",fraction:2},

IQD:{uSingle :"دينار عراقي",uDouble:"ديناران عراقيان",uPlural:"دنانير عراقية",uGender:"male",
 sSingle :"فلس",sDouble:"فلسان",sPlural:"فلوس",sGender:"male",fraction:2},

JOD:{uSingle :"دينار أردني",uDouble:"ديناران أردنيان",uPlural:"دنانير أردنية",uGender:"male",
 sSingle :"فلس",sDouble:"فلسان",sPlural:"فلوس",sGender:"male",fraction:3},

KWD:{uSingle :"دينار كويتي",uDouble:"ديناران كويتيان",uPlural:"دنانير كويتية",uGender:"male",
 sSingle :"فلس",sDouble:"فلسان",sPlural:"فلوس",sGender:"male",fraction:3},

LBP:{uSingle :"ليرة لبنانية",uDouble:"ليرتان لبنانيتان",uPlural :"ليرات لبنانية",uGender:"female",
 sSingle :"قرش",sDouble:"قرشان",sPlural:"قروش",sGender:"male",fraction:2},

LYD:{uSingle :"دينار ليبي",uDouble:"ديناران ليبيان",uPlural:"دنانير ليبية",uGender:"male",
 sSingle:"درهم",sDouble:"درهمان",sPlural: "دراهم",sGender:"male",fraction:3},

MAD:{uSingle :"درهم مغربي",uDouble:"درهمان مغربيان",uPlural:"دراهم مغربية",uGender:"male",
 sSingle :"سنتيم",sDouble:"سنتيمان",sPlural:"سنتيمات",sGender:"male",fraction:2},

OMR:{uSingle :"ريال عماني",uDouble:"ريالان عمانيان",uPlural:"ريالات عمانية",uGender:"male",
 sSingle :"بيسة",sDouble:"بيستان",sPlural:"بيسات",sGender:"female",fraction:3},

QAR:{uSingle:"ريال قطري",uDouble:"ريالان قطريان",uPlural:"ريالات قطرية",uGender:"male",
 sSingle:"درهم",sDouble:"درهمان",sPlural: "دراهم",sGender:"male",fraction:2},

SAR:{uSingle:"ريال سعودي",uDouble:"ريالان سعوديان",uPlural:"ريالات سعودية",uGender:"male",
 sSingle:"هللة",sDouble:"هللتان",sPlural: "هللات",sGender:"female",fraction:2},

SDG:{uSingle :"جنيه سوداني",uDouble:"جنيهان سودانيان",uPlural:"جنيهات سودانية",uGender:"male",
 sSingle :"قرش",sDouble:"قرشان",sPlural:"قروش",sGender:"male",fraction:2},

SOS:{uSingle :"شلن صومالي",uDouble:"شلنان صوماليان",uPlural:"شلنات صومالية",uGender:"male",
 sSingle:"سنت",sDouble:"سنتان",sPlural:"سنتات",sGender:"male",fraction:2},

SSP:{uSingle :"جنيه جنوب سوداني",uDouble:"جنيهان جنوب سودانيان",uPlural:"جنيهات جنوب سودانية",uGender:"male",
 sSingle :"قرش",sDouble:"قرشان",sPlural:"قروش",sGender:"male",fraction:2},

SYP:{uSingle :"ليرة سورية",uDouble:"ليرتان سوريتان",uPlural :"ليرات سورية",uGender:"female",
 sSingle :"قرش",sDouble:"قرشان",sPlural:"قروش",sGender:"male",fraction:2},

TND:{uSingle :"دينار تونسي",uDouble:"ديناران تونسيان",uPlural:"دنانير تونسية",uGender:"male",
 sSingle :"مليم",sDouble:"مليمان",sPlural:"ملاليم",sGender:"male",fraction:3},

USD:{uSingle:"دولار أمريكي",uDouble:"دولاران أمريكيان",uPlural:"دولارات أمريكية",uGender:"male",
 sSingle:"سنت",sDouble:"سنتان",sPlural:"سنتات",sGender:"male",fraction:2},

YER:{uSingle:"ريال يمني",uDouble:"ريالان يمنيان",uPlural:"ريالات يمنية",uGender:"male",
 sSingle:"فلس",sDouble:"فلسان",sPlural: "فلوس",sGender:"male",fraction:2},

//==== add here

}; // end of list

//***********************************************










//========================
var r=0; // test tracker
//===============
r |= test(1,"QAR",{},"ريال قطري واحد");
r |= test(1.01,"QAR",{},"ريال قطري واحد، ودرهم واحد");
r |= test(0.02,"QAR",{},"صفر ريال قطري، ودرهمان اثنان");
r |= test(2.08,"QAR",{},"ريالان قطريان اثنان، وثمانية دراهم");
r |= test(2.03,"QAR",{},"ريالان قطريان اثنان، وثلاثة دراهم");
r |= test(2.25,"QAR",{},"ريالان قطريان اثنان، وخمسة وعشرون درهمًا");
r |= test(21.18,"QAR",{},"واحد وعشرون ريالًا قطريًا، وثمانية عشر درهمًا");
r |= test(221.21,"QAR",{},"مائتان وواحد وعشرون ريالًا قطريًا، وواحد وعشرون درهمًا");
r |= test(200.21,"QAR",{},"مائتا ريال قطري، وواحد وعشرون درهمًا");
r |= test(2000.15,"QAR",{},"ألفا ريال قطري، وخمسة عشر درهمًا");
r |= test(21022.38,"QAR",{},"واحد وعشرون ألفًا واثنان وعشرون ريالًا قطريًا، وثمانية وثلاثون درهمًا");
r |= test(200000.38,"QAR",{},"مائتا ألف ريال قطري، وثمانية وثلاثون درهمًا");
r |= test(2000000.123,"QAR",{},"مليونا ريال قطري، واثنا عشر درهمًا");

if (r==0) console.log("✅ Test Cases - Male Currency & Male Sub-Currency   ....Passed.");

//========================
r |= test(1,"LBP",{},"ليرة لبنانية واحدة");
r |= test(1.01,"LBP",{},"ليرة لبنانية واحدة، وقرش واحد");
r |= test(0.02,"LBP",{},"صفر ليرة لبنانية، وقرشان اثنان");
r |= test(2.08,"LBP",{},"ليرتان لبنانيتان اثنتان، وثمانية قروش");
r |= test(2.03,"LBP",{},"ليرتان لبنانيتان اثنتان، وثلاثة قروش");
r |= test(2.25,"LBP",{},"ليرتان لبنانيتان اثنتان، وخمسة وعشرون قرشًا");
r |= test(21.18,"LBP",{},"إحدى وعشرون ليرةً لبنانيةً، وثمانية عشر قرشًا");
r |= test(221.21,"LBP",{},"مائتان وإحدى وعشرون ليرةً لبنانيةً، وواحد وعشرون قرشًا");
r |= test(200.21,"LBP",{},"مائتا ليرة لبنانية، وواحد وعشرون قرشًا");
r |= test(2000.15,"LBP",{},"ألفا ليرة لبنانية، وخمسة عشر قرشًا");
r |= test(21022.38,"LBP",{},"واحد وعشرون ألفًا واثنتان وعشرون ليرةً لبنانيةً، وثمانية وثلاثون قرشًا");
r |= test(200000.38,"LBP",{},"مائتا ألف ليرة لبنانية، وثمانية وثلاثون قرشًا");
r |= test(2000000.123,"LBP",{},"مليونا ليرة لبنانية، واثنا عشر قرشًا");

if (r==0) console.log("✅ Test Cases - Female Currency & Male Sub-Currency   ....Passed.");

//========================
r |= test(1,"OMR",{},"ريال عماني واحد");
r |= test(1.01,"OMR",{},"ريال عماني واحد، وعشر بيسات");
r |= test(0.02,"OMR",{},"صفر ريال عماني، وعشرون بيسةً");
r |= test(2.08,"OMR",{},"ريالان عمانيان اثنان، وثمانون بيسةً");
r |= test(2.03,"OMR",{},"ريالان عمانيان اثنان، وثلاثون بيسةً");
r |= test(2.25,"OMR",{},"ريالان عمانيان اثنان، ومائتان وخمسون بيسةً");
r |= test(21.18,"OMR",{},"واحد وعشرون ريالًا عمانيًا، ومائة وثمانون بيسةً");
r |= test(221.21,"OMR",{},"مائتان وواحد وعشرون ريالًا عمانيًا، ومائتان وعشر بيسات");
r |= test(200.21,"OMR",{},"مائتا ريال عماني، ومائتان وعشر بيسات");
r |= test(2000.15,"OMR",{},"ألفا ريال عماني، ومائة وخمسون بيسةً");
r |= test(21022.38,"OMR",{},"واحد وعشرون ألفًا واثنان وعشرون ريالًا عمانيًا، وثلاثمائة وثمانون بيسةً");
r |= test(200000.38,"OMR",{},"مائتا ألف ريال عماني، وثلاثمائة وثمانون بيسةً");
r |= test(2000000.123,"OMR",{},"مليونا ريال عماني، ومائة وثلاث وعشرون بيسةً");

if (r==0) console.log("✅ Test Cases - Male Currency & Female Sub-Currency   ....Passed.");


//------------------
function test(n,code,options,should) {
let result = tafqeet(n,code,options);
if (result !== should) {console.log(`${n} Output   : ${result}\n${n} Should be: ${should}`);return 1;}

}


let element = document.getElementById('toArabicWords');
element.innerHTML = tafqeet(element.dataset.number, 'LYD');
</script>
