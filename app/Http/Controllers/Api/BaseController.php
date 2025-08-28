<?php

namespace App\Http\Controllers\Api;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller as Controller;


/**
 * Base API Controller
 * 
 * Provides common functionality for all API controllers including
 * standardized response formatting and error handling methods.
 * 
 * @package App\Http\Controllers\Api
 * @author PMT Development Team
 * @version 1.0
 */
class BaseController extends Controller
{
    /**
     * Send a successful API response
     *
     * @param mixed $result The data to be returned in the response
     * @param string $message Success message
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];


        return response()->json($response, 200);
    }


    /**
     * Send an error API response
     *
     * @param string $error Error message
     * @param array $errorMessages Additional error details
     * @param int $code HTTP status code (default: 499)
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendError($error, $errorMessages = [], $code = 499)
    {
        $response = [
            'success' => false,
            'message' => $error,
            'data' => []
        ];


        if (!empty($errorMessages)) {
            $errorMessages = (array)json_decode(json_encode($errorMessages));

            if (isset($errorMessages[0]) && is_array($errorMessages[0])) {
                $response['message'] = $error . "\n" . implode("\n", array_keys($errorMessages->toArray()));
            }
            $response['error'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

    /**
     * Convert a number to Indian currency format
     * 
     * @param float $number The number to convert
     * @return string Formatted Indian currency string
     */
    function getIndianCurrency($number)
    {
        $decimal = round($number - ($no = floor($number)), 2) * 100;
        $hundred = null;
        $digits_length = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            0 => '',
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
            11 => 'eleven',
            12 => 'twelve',
            13 => 'thirteen',
            14 => 'fourteen',
            15 => 'fifteen',
            16 => 'sixteen',
            17 => 'seventeen',
            18 => 'eighteen',
            19 => 'nineteen',
            20 => 'twenty',
            30 => 'thirty',
            40 => 'forty',
            50 => 'fifty',
            60 => 'sixty',
            70 => 'seventy',
            80 => 'eighty',
            90 => 'ninety'
        );
        $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
        while ($i < $digits_length) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += $divider == 10 ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str[] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural . ' ' . $hundred : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
            } else $str[] = null;
        }
        $Rupees = implode('', array_reverse($str));
        $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
        return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
    }
}
