<?php
/*
Full Name: [HAFIEZ ZAKUAN BIN MUALIP]
Student Reg. Number: 18DIT25F1087
Class: SW4_G1
Track & Group: [SOFTWARE GROUP 1]
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    /** @var array<string, array{id:string,name:string,type:string,normalRate:float,peakRate:float}> */
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException('Invalid court selected.');
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Booking duration must be between 1 and 4 hours.');
        }

        if (!preg_match('/^(08|09|1[0-9]|20|21):00$/', $startTime)) {
            throw new InvalidArgumentException('Start time must be a full hour between 08:00 and 21:00.');
        }

        $startHour = (int)substr($startTime, 0, 2);
        if (($startHour + $hours) > 22) {
            throw new InvalidArgumentException('Booking must end by 22:00.');
        }

        $court = $this->courts[$courtId];
        $fee = 0.0;

        for ($hour = $startHour; $hour < ($startHour + $hours); $hour++) {
            $fee += ($hour >= 17 && $hour < 22)
                ? (float)$court['peakRate']
                : (float)$court['normalRate'];
        }

        if ($hours >= 3) {
            $fee *= 0.90;
        }

        return round($fee, 2);
    }
}
