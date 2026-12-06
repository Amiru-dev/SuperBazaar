<?php

// Buy-now uses exactly the same finalization/verification path as cart
// checkout. The local branch reads the buy-now stock/qty override from the
// posted payment object; production reads the server-created pending order.
require __DIR__ . "/checkoutProcess.php";
