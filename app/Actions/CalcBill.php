<?php 

namespace App\Actions;

use App\Models\LandingBill;

class CalcBill 
{
    protected $bill = null;
    protected $waitingFee;
    protected $totalHours;
    protected $airplane = $this->bill->airplane;
    protected 
    public function __construct(LandingBill $bill) {
        $this->bill = $bill;
    }


    function setWatingFees() {
        $this->waitingFee = 0;
        $total = 0;
        $totalHours = $this->totalHours >= 12 ? 12 : $this->totalHours;
        $originWeight = $this->airplane
          ? $this->airplane->airplane_model->weight
          : $this->airplane_weight;
        $weight = $this->airplane
          ? $this->airplane->airplane_model->weight
          : $this->airplane_weight;
      
        if ($totalHours < 12) {
          if ($this->totalMinutes >= 1) {
            $totalHours += 1;
          }
        }
      
        if ($this->totalHours) {
          $total = 0;
      
          if ($weight > 150) {
            $total += ($weight - 150) * 0.7;
            $weight -= $weight - 150;
          }
      
          if ($weight >= 75) {
            $total += ($weight - 75) * 0.9;
            $weight -= $weight - 75;
          }
      
          if ($weight >= 25) {
            $total += ($weight - 25) * 1.1;
            $weight -= $weight - 25;
          }
          if ($weight > 0) {
            $total += $weight * 1.3;
          }
      
          $totalDeduction = 0;
      
          if ($totalHours <= 2) {
            $totalDeduction = 0;
          }
          if ($totalHours > 2 && $totalHours <= 6) {
            $totalDeduction = ($totalHours - 2) * $total;
          }
      
          if ($totalHours > 6) {
            $totalDeduction = ($totalHours - 6) * 0.5 * $total;
            $totalDeduction += 4 * $total;
          }
          // if ($totalDeduction < 100 && $totalHours > 2) {
          //   $totalDeduction = 100;
          // }
      
          if ($originWeight < 25 && $totalHours <= 2) {
            $totalDeduction = 0;
          }
          if ($totalDeduction > 0) {
            $this->enablewaitingFee = true;
          }
          $this->waitingFee = number_format($totalDeduction, 3);
        }
        // waitingFee
      }
}
