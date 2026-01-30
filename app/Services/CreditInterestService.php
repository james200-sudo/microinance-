<?php

namespace App\Services;

class CreditInterestService
{
    /**
     * Calculate monthly payment using Constant Annuity (French Amortization).
     * Formula: PMT = (P * r * (1 + r)^n) / ((1 + r)^n - 1)
     */
    public function calculateAnnuity(float $principal, float $annualRate, int $months): float
    {
        if ($annualRate <= 0) {
            return $principal / $months;
        }

        $monthlyRate = $annualRate / 100 / 12;
        
        return ($principal * $monthlyRate * pow(1 + $monthlyRate, $months)) /
               (pow(1 + $monthlyRate, $months) - 1);
    }

    /**
     * Calculate monthly payment using Flat Rate (Common in many MFIs).
     * Formula: Monthly = (Principal / Months) + (Principal * (Rate/100))
     * Note: Total Interest = Principal * (Rate/100) * Months
     */
    public function calculateFlatRate(float $principal, float $annualRate, int $months): float
    {
        $monthlyPrincipal = $principal / $months;
        $monthlyInterest = $principal * ($annualRate / 100);
        
        return $monthlyPrincipal + $monthlyInterest;
    }

    /**
     * Generate a repayment schedule based on chosen method.
     */
    public function generateSchedule(float $principal, float $annualRate, int $months, string $method = 'annuity', $startDate = null): array
    {
        $schedule = [];
        $startDate = $startDate ?: now();
        $monthlyPayment = $method === 'annuity' 
            ? $this->calculateAnnuity($principal, $annualRate, $months)
            : $this->calculateFlatRate($principal, $annualRate, $months);

        $remainingPrincipal = $principal;
        $monthlyRate = $annualRate / 100 / 12;

        for ($i = 1; $i <= $months; $i++) {
            if ($method === 'annuity') {
                $interest = $remainingPrincipal * $monthlyRate;
                $principalPart = $monthlyPayment - $interest;
            } else {
                $interest = $principal * ($annualRate / 100);
                $principalPart = $principal / $months;
            }

            $remainingPrincipal -= $principalPart;
            
            // Adjust last payment for rounding errors
            if ($i === $months) {
                $principalPart += $remainingPrincipal;
                $monthlyPayment = $principalPart + $interest;
                $remainingPrincipal = 0;
            }

            $schedule[] = [
                'numero_echeance' => $i,
                'date_echeance' => $startDate->copy()->addMonths($i),
                'montant_prevu' => round($monthlyPayment, 2),
                'principal' => round($principalPart, 2),
                'interet' => round($interest, 2),
                'statut' => 'en_attente',
            ];
        }

        return $schedule;
    }
}
