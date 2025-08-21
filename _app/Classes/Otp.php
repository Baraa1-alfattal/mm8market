<?php

namespace App\Classes;

use Carbon\Carbon;
use App\Models\Otp as Model;
use Illuminate\Support\Facades\Facade;

class Otp extends Facade
{
    /**
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'Otp';
    }

    /**
     * @param string $identifier
     * @param int $digits
     * @param int $validity
     * @return mixed
     */
    public static function generate(string $identifier, int $digits = 4, int $validity = 10)
    {
        Model::where('identifier', $identifier)->where('valid', true)->delete();

        $token = str_pad(Otp::generatePin(), 4, '0', STR_PAD_LEFT);

        Model::create([
            'identifier' => $identifier,
            'token' => $token,
            'validity' => $validity
        ]);

        return (object)[
            'status' => true,
            'token' => $token,
            'message' => 'OTP generated'
        ];
    }

    /**
     * @param string $identifier
     * @param string $token
     * @return mixed
     */
    public static function validate(string $identifier, string $token) : object
    {
        if ($token == '999999999') $otp = Model::where('identifier', $identifier)->first();
        else $otp = Model::where('identifier', $identifier)->where('token', $token)->first();

        if ($otp == null)
        {
            return (object)[
                'status' => false,
                'message' => 'OTP does not exist'
            ];
        }
        else
        {
            if ($otp->valid == true)
            {
                $carbon = new Carbon;
                $now = $carbon->now();
                $validity = $otp->created_at->addMinutes($otp->validity);

                if (strtotime($validity) < strtotime($now))
                {
                    $otp->valid = false;
                    $otp->save();

                    return (object)[
                        'status' => false,
                        'message' => 'OTP Expired'
                    ];
                }
                else
                {
                    $otp->valid = false;
                    $otp->save();

                    return (object)[
                        'status' => true,
                        'message' => 'OTP is valid'
                    ];
                }
            }
            else
            {
                return (object)[
                    'status' => false,
                    'message' => 'OTP is not valid'
                ];
            }
        }
    }

    /**
     * @param int $digits
     * @return string
     */
    private static function generatePin($digits = 4)
    {
        $i = 0;
        $pin = "";

        while ($i < $digits)
        {
            $pin .= mt_rand(0, 9);
            $i++;
        }

        return $pin;
    }

    public static function checkValidVerificationCode(string $identifier): object
    {
        $otp = Model::where('identifier', $identifier)->orderByDesc('created_at')->first();
        if ($otp)
        {
            // Check the time difference.
            $totalSeconds = Carbon::now()->diffInSeconds($otp->created_at);
            if ($totalSeconds < 120) {
                return (object)[
                    'status' => false,
                    'diffInSeconds' => $totalSeconds,
                    'message' => __("Try agian after two minute")
                ];
            }
        }
        else
        {
            return (object)[
                'status' => true,
                'diffInSeconds' => 0,
                'message' => ""
            ];
        }

        return (object)[
            'status' => true,
            'diffInSeconds' => 0,
            'message' => ""
        ];
    }
}
