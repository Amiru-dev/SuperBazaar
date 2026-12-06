const APP_BASE = '';
const ADMIN_BASE = 'admin/';

function signUp() {
    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var email = document.getElementById("email");
    var mobile = document.getElementById("mobile");
    var username = document.getElementById("username");
    var password = document.getElementById("password");

    var f = new FormData();
    f.append("f", fname.value);
    f.append("l", lname.value);
    f.append("e", email.value);
    f.append("m", mobile.value);
    f.append("u", username.value);
    f.append("p", password.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText.trim();

            if (response == "Success") {
                document.getElementById("msg3").innerHTML = "Registration Successful! Redirecting to Sign In...";
                document.getElementById("msg3").className = "alert alert-success";
                document.getElementById("msgDiv3").className = "d-block";

                fname.value = "";
                lname.value = "";
                email.value = "";
                mobile.value = "";
                username.value = "";
                password.value = "";

                setTimeout(function () {
                    window.location = APP_BASE + "signIn.php";
                }, 1200);

            } else {

                document.getElementById("msg3").innerHTML = response;
                document.getElementById("msg3").className = "alert alert-danger";
                document.getElementById("msgDiv3").className = "d-block";
            }
        }
    };

    request.open("POST", APP_BASE + "api/signUpProcess.php", true);
    request.send(f);
}


function signIn() {

    var un = document.getElementById("un");
    var pw = document.getElementById("pw");
    var rm = document.getElementById("rm");

    var f = new FormData();
    f.append("u", un.value);
    f.append("p", pw.value);
    f.append("r", rm && rm.checked ? "1" : "0");

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response == "Success") {
                document.getElementById("msg2").innerHTML = "Login Successful";
                document.getElementById("msg2").className = "alert alert-success";
                document.getElementById("msgDiv2").className = "d-block";

                un.value = "";
                pw.value = "";

                window.location = APP_BASE + "index.php";

            } else {
                document.getElementById("msg2").innerHTML = response;
                document.getElementById("msgDiv2").className = "d-block";
            }
        }
    };

    request.open("POST", APP_BASE + "api/signInProcess.php", true);
    request.send(f);
}

function reload() {
    location.reload();
}

function printDiv() {
    var original = document.body.innerHTML;
    var printArea = document.getElementById("printArea").innerHTML;

    document.body.innerHTML = printArea;

    window.print();

    document.body.innerHTML = original;
}

function loadProduct(x) {

    var page = x;

    var f = new FormData();
    f.append("p", page);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            document.getElementById("pid").innerHTML = response;

        }
    };

    request.open("POST", APP_BASE + "api/loadProductProcess.php", true);
    request.send(f);

}

function searchProduct(x) {

    var page = x;
    var product = document.getElementById("product");

    var f = new FormData();
    f.append("p", product.value);
    f.append("pg", page);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            document.getElementById("pid").innerHTML = response;

        }
    };

    request.open("POST", APP_BASE + "api/searchProductProcess.php", true);
    request.send(f);

}

function viewFilter() {

    var filterElement = document.getElementById("filterId");

    if (filterElement.classList.contains("d-none")) {
        filterElement.classList.remove("d-none");
        filterElement.classList.add("d-block");

    } else {
        filterElement.classList.remove("d-block");
        filterElement.classList.add("d-none");
    }

}

function advSearchProduct(x) {

    var page = x;
    var color = document.getElementById("color").value;
    var cat = document.getElementById("cat").value;
    var brand = document.getElementById("brand").value;
    var series = document.getElementById("series").value;
    var min = document.getElementById("min").value;
    var max = document.getElementById("max").value;

    var f = new FormData();
    f.append("pg", page);
    f.append("co", color || 0);
    f.append("cat", cat || 0);
    f.append("b", brand || 0);
    f.append("s", series || 0);
    f.append("min", min || 0);
    f.append("max", max || 0);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            document.getElementById("pid").innerHTML = response;
        }
    };

    request.open("POST", APP_BASE + "api/advSearchProductProcess.php", true);
    request.send(f);
}

function uploadImg() {

    var img = document.getElementById("imgUploader");

    var f = new FormData();
    f.append("i", img.files[0]);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            response = response.trim();

            if (response.indexOf("assets/img/profileImg/") === 0) {
                document.getElementById("i").src = response;
                img.value = "";

                document.getElementById("msg").innerHTML = "Profile Image uploaded successfully";
                document.getElementById("msg").className = "alert alert-success";
                document.getElementById("msgDiv").className = "d-block";
            } else {
                document.getElementById("msg").innerHTML = response == "empty"
                    ? "Please Upload a Profile Image"
                    : response;
                document.getElementById("msg").className = "alert alert-danger";
                document.getElementById("msgDiv").className = "d-block";
            }

        }
    };

    request.open("POST", APP_BASE + "api/profileImgUploadProcess.php", true);
    request.send(f);

}

function updateData() {
    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var mobile = document.getElementById("mobile");
    var no = document.getElementById("no");
    var line1 = document.getElementById("line1");
    var line2 = document.getElementById("line2");

    var f = new FormData();
    f.append("f", fname.value);
    f.append("l", lname.value);
    f.append("m", mobile.value);
    f.append("n", no.value);
    f.append("l1", line1.value);
    f.append("l2", line2.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response == "Success") {
                document.getElementById("msg2").innerHTML = "Update Successful";
                document.getElementById("msg2").className = "alert alert-success";
                document.getElementById("msgDiv2").className = "d-block";

            } else {
                document.getElementById("msg2").innerHTML = response;
                document.getElementById("msgDiv2").className = "d-block";

            }
        };

    }

    request.open("POST", APP_BASE + "api/updateDataProcess.php", true);
    request.send(f);
}

function changePassword() {
    var current = document.getElementById("cpw");
    var newPw = document.getElementById("newPw");
    var confirmPw = document.getElementById("confirmPw");

    if (!current.value || !newPw.value || !confirmPw.value) {
        Swal.fire({
            title: 'Wait!',
            text: 'Please complete all password fields',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }

    if (newPw.value !== confirmPw.value) {
        Swal.fire({
            title: 'Oops!',
            text: 'New passwords do not match',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }

    var f = new FormData();
    f.append("cp", current.value);
    f.append("np", newPw.value);
    f.append("np2", confirmPw.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText.trim();

            if (response == "Success") {
                current.value = "";
                newPw.value = "";
                confirmPw.value = "";
                Swal.fire({
                    title: 'Job Done!',
                    text: 'Password changed successfully',
                    icon: 'success',
                    confirmButtonText: 'Nice'
                });
            } else {
                Swal.fire({
                    title: 'Oops!',
                    text: response,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    };

    request.open("POST", APP_BASE + "api/changePasswordProcess.php", true);
    request.send(f);
}

function emptyWishlist() {

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete your wishlist?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete it!',
        cancelButtonText: 'No, keep it'
    }).then((result) => {
        if (result.isConfirmed) {
            var f = new FormData();

            var request = new XMLHttpRequest();

            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    var response = request.responseText;

                    if (response == "Item Deleted Successfully") {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'All items of wishlist deleted successfully',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            reload();

                        });

                    } else {
                        Swal.fire({
                            title: 'Boom!',
                            text: 'Please Sign In first',
                            icon: 'error',
                            confirmButtonText: 'OK'

                        }).then(() => {
                            window.location = APP_BASE + "homepage.php";

                        });
                    }

                }
            };

            request.open("POST", APP_BASE + "api/emptywishlistProcess.php", true);
            request.send(f);
        }
    });
}

function signOut() {

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to log out?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Sign me out!',
        cancelButtonText: 'No, let me in'
    }).then((result) => {
        if (result.isConfirmed) {

            var request = new XMLHttpRequest();

            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    var response = request.responseText;

                    if (response == "Success") {
                        Swal.fire({
                            title: 'Signed Out!',
                            text: 'Success',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location = APP_BASE + "index.php";

                        });

                    } else {
                        Swal.fire({
                            title: 'Boom!',
                            text: 'Please Sign In first',
                            icon: 'error',
                            confirmButtonText: 'OK'

                        }).then(() => {
                            window.location = APP_BASE + "homepage.php";

                        });
                    }

                }
            };

            request.open("POST", APP_BASE + "api/signOutProcess.php", true);
            request.send();
        }
    });
}

function loadCategory(catId, x) {

    var page = x;

    var f = new FormData();
    f.append("cat", catId);
    f.append("p", page);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            document.getElementById("pid").innerHTML = response;
        }
    };

    request.open("POST", APP_BASE + "api/loadCategoryProcess.php", true);
    request.send(f);

}

function addtoCart(x) {

    var stockId = x;
    var qty = document.getElementById("qty");

    if (qty.value > 0) {

        var f = new FormData();
        f.append("s", stockId);
        f.append("q", qty.value);

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;

                if (response == "fail") {
                    Swal.fire({
                        title: 'Sorry!',
                        text: 'Please Sign In first',
                        icon: 'error',
                        confirmButtonText: 'OK'

                    }).then(() => {
                        qty.value = "";
                        window.location = APP_BASE + "homepage.php";

                    })

                } else if (response == "Cart Item Updated Successfully") {
                    Swal.fire({
                        title: 'Updated!',
                        text: 'Cart Item Updated Successfully',
                        icon: 'success',
                        confirmButtonText: 'Nice'
                    })
                    qty.value = "";

                } else if (response == "You already have all available stock in your cart.") {
                    Swal.fire({
                        title: 'Already in Your Cart',
                        text: 'You already have all available stock for this item in your cart. You can checkout now or reduce the quantity in your cart.',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    })
                    qty.value = "";

                } else if (response == "Stock Quantity has been exceeded!") {
                    Swal.fire({
                        title: 'Oops!',
                        text: 'Stock Quantity has been exceeded!',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    })
                    qty.value = "";

                } else if (response == "Item Added to Cart Successfully") {
                    Swal.fire({
                        title: 'Done!',
                        text: 'Item Added to Cart Successfully',
                        icon: 'success',
                        confirmButtonText: 'Good'
                    })
                    qty.value = "";

                } else if (response == "Your Stock is not Found") {
                    Swal.fire({
                        title: 'Sorry!',
                        text: 'Your Stock is not Found',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    })
                    qty.value = "";
                };

            }
        };

        request.open("POST", APP_BASE + "api/addtoCartProcess.php", true);
        request.send(f);

    } else if (qty.value == "") {
        Swal.fire({
            title: 'Wait!',
            text: 'Please Enter your Quantity',
            icon: 'error',
            confirmButtonText: 'OK'

        })

    } else if (qty.value == 0) {
        Swal.fire({
            title: 'Sorry!',
            text: 'Minimum Quantity is 1',
            icon: 'error',
            confirmButtonText: 'OK'
        })

    } else {
        Swal.fire({
            title: 'Oops!',
            text: 'Something went wrong',
            icon: 'error',
            confirmButtonText: 'OK'
        })
    }
}

function addtoCart2(x) {

    var stockId = x;
    var qty = document.getElementById("qty2");

    if (qty.value > 0) {

        var f = new FormData();
        f.append("s", stockId);
        f.append("q", qty.value);

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;

                if (response == "fail") {
                    Swal.fire({
                        title: 'Sorry!',
                        text: 'Please Sign In first',
                        icon: 'error',
                        confirmButtonText: 'OK'

                    }).then(() => {
                        qty.value = "";
                        window.location = APP_BASE + "homepage.php";

                    })

                } else if (response == "Cart Item Updated Successfully") {
                    Swal.fire({
                        title: 'Updated!',
                        text: 'Cart Item Updated Successfully',
                        icon: 'success',
                        confirmButtonText: 'Nice'
                    }).then(() => {
                        qty.value = "";
                        window.location = APP_BASE + "cart.php";

                    })

                } else if (response == "You already have all available stock in your cart.") {
                    Swal.fire({
                        title: 'Already in Your Cart',
                        text: 'You already have all available stock for this item in your cart. You can checkout now or reduce the quantity in your cart.',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        qty.value = "";

                    })

                } else if (response == "Stock Quantity has been exceeded!") {
                    Swal.fire({
                        title: 'Oops!',
                        text: 'Stock Quantity has been exceeded!',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        qty.value = "";
                        reload();

                    })

                } else if (response == "Item Added to Cart Successfully") {
                    Swal.fire({
                        title: 'Done!',
                        text: 'Item Added to Cart Successfully',
                        icon: 'success',
                        confirmButtonText: 'Good'
                    }).then(() => {
                        qty.value = "";
                        window.location = APP_BASE + "cart.php";

                    })

                } else if (response == "Your Stock is not Found") {
                    Swal.fire({
                        title: 'Sorry!',
                        text: 'Your Stock is not Found',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        qty.value = "";
                        reload();

                    })

                };

            }
        };

        request.open("POST", APP_BASE + "api/addtoCartProcess.php", true);
        request.send(f);

    } else if (qty.value == "") {
        Swal.fire({
            title: 'Wait!',
            text: 'Please Enter your Quantity',
            icon: 'error',
            confirmButtonText: 'OK'

        })

    } else if (qty.value == 0) {
        Swal.fire({
            title: 'Sorry!',
            text: 'Minimum Quantity is 1',
            icon: 'error',
            confirmButtonText: 'OK'
        })

    } else {
        Swal.fire({
            title: 'Oops!',
            text: 'Something went wrong',
            icon: 'error',
            confirmButtonText: 'OK'
        })
    }
}

function addWishlistToCart(stockId, wishlistId) {
    var qty = document.getElementById("qty2" + wishlistId);

    if (!qty || !(parseInt(qty.value) > 0)) {
        Swal.fire({
            title: 'Sorry!',
            text: 'Minimum Quantity is 1',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }

    var f = new FormData();
    f.append("s", stockId);
    f.append("q", qty.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText.trim();

            if (response == "Item Added to Cart Successfully" || response == "Cart Item Updated Successfully") {
                Swal.fire({
                    title: 'Done!',
                    text: 'Item added to cart',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            } else if (response == "fail") {
                window.location = APP_BASE + "homepage.php";
            } else {
                Swal.fire({
                    title: 'Oops!',
                    text: response,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    };

    request.open("POST", APP_BASE + "api/addtoCartProcess.php", true);
    request.send(f);
}

function addtoWishlist(x) {

    var stockId = x;
    var qty = 1;

    var f = new FormData();
    f.append("s", stockId);
    f.append("q", qty);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response == "fail") {
                Swal.fire({
                    title: 'Sorry!',
                    text: 'Please Sign In first',
                    icon: 'error',
                    confirmButtonText: 'OK'

                }).then(() => {
                    window.location = APP_BASE + "homepage.php";

                })

            } else if (response == "Wishlist Item Updated Successfully") {
                Swal.fire({
                    title: 'Updated!',
                    text: 'Wishlist Item Updated Successfully',
                    icon: 'success',
                    confirmButtonText: 'Nice'
                })


            } else if (response == "Stock Quantity has been exceeded!") {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Stock Quantity has been exceeded!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                })

            } else if (response == "Item Added to Wishlist Successfully") {
                Swal.fire({
                    title: 'Done!',
                    text: 'Item Added to Wishlist Successfully',
                    icon: 'success',
                    confirmButtonText: 'Good'
                })

            } else if (response == "Your Stock is not Found") {
                Swal.fire({
                    title: 'Sorry!',
                    text: 'Your Stock is not Found',
                    icon: 'error',
                    confirmButtonText: 'OK'
                })
            };

        }
    };

    request.open("POST", APP_BASE + "api/addtoWishlistProcess.php", true);
    request.send(f);

}

function loadCart() {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response.trim() == "fail") {
                window.location = APP_BASE + "signIn.php";
                return;
            }

            document.getElementById("cartBody").innerHTML = response;
        }
    };

    request.open("POST", APP_BASE + "api/loadCartProcess.php", true);
    request.send();

}

function loadWishlist() {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response.trim() == "fail") {
                window.location = APP_BASE + "signIn.php";
                return;
            }

            document.getElementById("wishlistBody").innerHTML = response;
        }
    };

    request.open("POST", APP_BASE + "api/loadWishlistProcess.php", true);
    request.send();

}

function incrementCartQty(x) {

    var cartId = x;
    var qty = document.getElementById("qty" + x);
    var newQty = parseInt(qty.value) + 1;

    var f = new FormData();
    f.append("c", cartId);
    f.append("q", newQty);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response == "Success") {
                qty.value = parseInt(qty.value) + 1;
                loadCart();

            } else if (response == "Product Quantity exceeded!") {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Product Quantity exceeded!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                })

            } else {
                Swal.fire({
                    title: 'Sorry!',
                    text: 'Cart Item not Found',
                    icon: 'error',
                    confirmButtonText: 'OK'
                })
            }

        }
    };

    request.open("POST", APP_BASE + "api/updateCartQtyProcess.php", true);
    request.send(f);
}

function incrementWishlistQty(x) {

    var wishlistId = x;
    var qty = document.getElementById("qty2" + x);
    var newQty = parseInt(qty.value) + 1;

    var f = new FormData();
    f.append("c", wishlistId);
    f.append("q", newQty);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response == "Success") {
                qty.value = parseInt(qty.value) + 1;
                loadWishlist();

            } else if (response == "Product Quantity exceeded!") {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Product Quantity exceeded!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                })

            } else {
                Swal.fire({
                    title: 'Sorry!',
                    text: 'Wishlist Item not Found',
                    icon: 'error',
                    confirmButtonText: 'OK'
                })
            }

        }
    };

    request.open("POST", APP_BASE + "api/updateWishlistQtyProcess.php", true);
    request.send(f);
}

function decrementCartQty(x) {

    var cartId = x;
    var qty = document.getElementById("qty" + x);
    var newQty = parseInt(qty.value) - 1;

    var f = new FormData();
    f.append("c", cartId);
    f.append("q", newQty);

    if (newQty > 0) {
        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;

                if (response == "Success") {
                    qty.value = parseInt(qty.value) - 1;
                    loadCart();

                } else if (response == "Cart Item not Found") {
                    Swal.fire({
                        title: 'Oops!',
                        text: 'Cart Item not Found',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    })

                } else {
                    Swal.fire({
                        title: 'Sorry!',
                        text: 'Something went wrong',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    })
                }
            }
        };

        request.open("POST", APP_BASE + "api/updateCartQtyProcess.php", true);
        request.send(f);
    }

}

function decrementWishlistQty(x) {

    var wishlistId = x;
    var qty = document.getElementById("qty2" + x);
    var newQty = parseInt(qty.value) - 1;

    var f = new FormData();
    f.append("c", wishlistId);
    f.append("q", newQty);

    if (newQty > 0) {
        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;

                if (response == "Success") {
                    qty.value = parseInt(qty.value) - 1;
                    loadWishlist();

                } else if (response == "Wishlist Item not Found") {
                    Swal.fire({
                        title: 'Oops!',
                        text: 'Wishlist Item not Found',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    })

                } else {
                    Swal.fire({
                        title: 'Sorry!',
                        text: 'Something went wrong',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    })
                }
            }
        };

        request.open("POST", APP_BASE + "api/updateWishlistQtyProcess.php", true);
        request.send(f);
    }

}


function removeCart(x) {

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete this item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, keep it'
    }).then((result) => {
        if (result.isConfirmed) {
            var f = new FormData();
            f.append("c", x);

            var request = new XMLHttpRequest();

            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    var response = request.responseText;

                    Swal.fire({
                        title: 'Deleted!',
                        text: response,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        reload();
                    })
                }
            };

            request.open("POST", APP_BASE + "api/removeCartProcess.php", true);
            request.send(f);
        }
    });
}

function removeWishlist(x) {

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete this item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, keep it'
    }).then((result) => {
        if (result.isConfirmed) {
            var f = new FormData();
            f.append("c", x);

            var request = new XMLHttpRequest();

            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    var response = request.responseText;

                    Swal.fire({
                        title: 'Deleted!',
                        text: response,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        reload();
                    })
                }
            };

            request.open("POST", APP_BASE + "api/removeWishlistProcess.php", true);
            request.send(f);
        }
    });
}


function checkOut() {

    var f = new FormData();
    f.append("cart", true);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState != 4) {
            return;
        }

        var payment = null;

        try {
            payment = JSON.parse(request.responseText);
        } catch (e) {
            payment = null;
        }

        if (!payment) {
            if (request.responseText.trim() == "fail") {
                window.location = APP_BASE + "signIn.php";
                return;
            }

            Swal.fire({
                title: 'Oops!',
                text: 'Something went wrong. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (payment.resp == "out") {
            Swal.fire({
                title: 'Sorry!',
                text: 'One or more items are out of stock',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (payment.resp == "empty") {
            Swal.fire({
                title: 'Your cart is empty',
                text: 'Add a product before checking out',
                icon: 'info',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (payment.resp == "error") {
            Swal.fire({
                title: 'Oops!',
                text: payment.message || 'Something went wrong',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        doCheckout(payment, APP_BASE + "api/checkoutProcess.php");
    };

    request.open("POST", APP_BASE + "api/paymentProcess.php", true);
    request.send(f);
}

function doCheckout(payment, path) {

    // Local development skips the hosted gateway and confirms the
    // server-issued payment snapshot directly. Production always sends
    // local=false, and its checkout endpoint is read-only anyway.
    if (payment.local === true) {
        confirmPayment(0);
        return;
    }

    if (typeof payhere === 'undefined') {
        Swal.fire({
            title: 'Payment unavailable',
            text: 'The payment gateway could not be loaded. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }

    function confirmPayment(attempt) {
        var f = new FormData();
        f.append("payment", JSON.stringify(payment));

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState != 4) {
                return;
            }

            var order = null;

            try {
                order = JSON.parse(request.responseText);
            } catch (e) {
                order = null;
            }

            if (!order) {
                Swal.fire({
                    title: 'Oops!',
                    text: 'We could not confirm your payment. Please check your order history.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            if (order.resp == "Success") {
                Swal.fire({
                    title: 'Good Job!',
                    text: order.message || 'Thank you for shopping with us',
                    icon: 'success',
                    confirmButtonText: 'You are Welcome'
                }).then(() => {
                    window.location = APP_BASE + "invoice.php?orderId=" + order.order_id;
                });
                return;
            }

            if (order.resp == "Pending") {
                if (attempt < 15) {
                    if (attempt === 0) {
                        Swal.fire({
                            title: 'Confirming payment...',
                            text: 'Please wait while we confirm your payment.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    }

                    setTimeout(function () {
                        confirmPayment(attempt + 1);
                    }, 2000);
                } else {
                    Swal.fire({
                        title: 'Payment processing',
                        text: 'Your payment is still being confirmed. Please check your order history in a few minutes.',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location = APP_BASE + "orderHistory.php";
                    });
                }
                return;
            }

            Swal.fire({
                title: 'Oops!',
                text: order.message || 'Payment was not completed',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        };

        request.open("POST", path, true);
        request.send(f);
    }

    // Payment completed. PayHere calls this after the checkout window closes.
    payhere.onCompleted = function onCompleted(orderId) {
        confirmPayment(0);
    };

    // Payment window closed without completing.
    payhere.onDismissed = function onDismissed() {
        Swal.fire({
            title: 'Payment cancelled',
            text: 'Your order was not completed. You can try again anytime.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    };

    // Error occurred.
    payhere.onError = function onError(error) {
        console.log("Payment error:" + error);
        Swal.fire({
            title: 'Payment failed',
            text: 'Something went wrong with the payment. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    };

    // Do not leak our internal environment flag to the gateway.
    delete payment.local;

    payhere.startPayment(payment);
}

function buyNow(stockId) {

    var qty = document.getElementById("qty");
    var quantity = parseInt(qty.value);

    if (quantity > 0) {

        var f = new FormData();
        f.append("cart", false);
        f.append("stockId", stockId);
        f.append("qty", quantity);

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState != 4) {
                return;
            }

            var payment = null;

            try {
                payment = JSON.parse(request.responseText);
            } catch (e) {
                payment = null;
            }

            if (!payment) {
                if (request.responseText.trim() == "fail") {
                    window.location = APP_BASE + "signIn.php";
                    return;
                }

                Swal.fire({
                    title: 'Oops!',
                    text: 'Something went wrong. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            if (payment.resp == "out") {
                Swal.fire({
                    title: 'Sorry!',
                    text: 'Out of Stock',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            if (payment.resp == "error" || payment.resp == "empty") {
                Swal.fire({
                    title: 'Sorry!',
                    text: payment.message || 'This product is not available',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            payment.stock_id = stockId;
            payment.qty = quantity;

            doCheckout(payment, APP_BASE + "api/buynowProcess.php");
        };

        request.open("POST", APP_BASE + "api/paymentProcess.php", true);
        request.send(f);

    } else if (qty.value == "") {
        Swal.fire({
            title: 'Wait!',
            text: 'Please Enter your Quantity',
            icon: 'error',
            confirmButtonText: 'OK'

        })

    } else if (qty.value == 0) {
        Swal.fire({
            title: 'Sorry!',
            text: 'Minimum Quantity is 1',
            icon: 'error',
            confirmButtonText: 'OK'
        })

    } else {
        Swal.fire({
            title: 'Oops!',
            text: 'Something went wrong',
            icon: 'error',
            confirmButtonText: 'OK'
        })
    }
}

function forgetPassword() {
    var email = document.getElementById("e");

    if (email.value != "") {

        var f = new FormData();
        f.append("e", email.value);

        var request = new XMLHttpRequest();

        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;

                if (response.indexOf("If that email") === 0) {
                    Swal.fire({
                        title: 'Check your inbox',
                        text: response,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        email.value = "";
                    });
                } else {
                    Swal.fire({
                        title: 'Sorry!',
                        text: response,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        };

        request.open("POST", APP_BASE + "api/forgetPasswordProcess.php", true);
        request.send(f);

    } else {
        // invalid email
        Swal.fire({
            title: 'Oops!',
            text: 'Please Enter Your Valid Email',
            icon: 'error',
            confirmButtonText: 'OK'
        })
    }
}

function resetPassword() {
    var vcode = document.getElementById("vcode");
    var np = document.getElementById("np");
    var np2 = document.getElementById("np2");

    if (!np.value || !np2.value) {
        Swal.fire({
            title: 'Oops!',
            text: 'Please enter your new password and confirm it',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }

    var f = new FormData();
    f.append("vcode", vcode.value);
    f.append("np", np.value);
    f.append("np2", np2.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;

            if (response == "success") {
                Swal.fire({
                    title: 'Job Done!',
                    text: 'Password Changed Successfully',
                    icon: 'success',
                    confirmButtonText: 'Nice'
                }).then(() => {
                    np.value = "";
                    np2.value = "";
                    window.location = APP_BASE + "signIn.php";
                });

            } else if (response == "nomatch") {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Passwords don\'t match',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });

            } else if (response == "nofound") {
                Swal.fire({
                    title: 'Sorry!',
                    text: 'This reset link is invalid or has expired',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            } else if (response) {
                Swal.fire({
                    title: 'Oops!',
                    text: response,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    };

    request.open("POST", APP_BASE + "api/resetPasswordProcess.php", true);
    request.send(f);
}

function back5() {
    window.location = APP_BASE + "index.php";
}

