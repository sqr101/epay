<?php

namespace App\Helpers;

class NameFormatter
{
  public static function formatTaxpayerName(array $taxpayerName): string
  {
    // Trim each part to avoid extra spaces
    $surname     = trim($taxpayerName['surname'] ?? '');
    $firstName   = trim($taxpayerName['first_name'] ?? '');
    $middleName  = trim($taxpayerName['middle_name'] ?? '');

    // Build the formatted string: "surname, first_name middle_name"
    $formatted = $surname;

    if ($firstName !== '') {
      $formatted .= ($surname !== '' ? ', ' : '') . $firstName;
    }

    if ($middleName !== '') {
      $formatted .= ' ' . $middleName;
    }

    return $formatted;
  }
}
