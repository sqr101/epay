<?php
if (! function_exists('peso')) {
  function peso($amount, $decimals = 2)
  {
    if (!is_numeric($amount)) {
      return '₱0.00';
    }

    return '₱' . number_format($amount, $decimals);
  }
}
