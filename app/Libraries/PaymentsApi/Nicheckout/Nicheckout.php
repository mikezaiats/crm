<?php

namespace App\Libraries\PaymentsApi\Nicheckout;

class Nicheckout
{
    public $url_api = '';

    public $merchant_id = '';

    public $merchant_password = '';

    public $receiver_email = '';

    public $cur_code = '';

    public $lang = '';

    public $version;

    public function __construct($merchant_id, $merchant_password, $receiver_email, $url_api, $cur_code, $lang)
    {
        $this->version = '3.1';
        $this->url_api = $url_api;
        $this->merchant_id = $merchant_id;
        $this->merchant_password = $merchant_password;
        $this->receiver_email = $receiver_email;
        $this->cur_code = $cur_code;
        $this->lang = $lang;
    }

    public function GetTransactionDetail($token)
    {
        $params = [
            'merchant_id' => $this->merchant_id,
            'merchant_password' => md5($this->merchant_password),
            'version' => $this->version,
            'function' => 'GetTransactionDetail',
            'token' => $token,
        ];

        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url_api);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, !is_local_env() ? 2 : 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field);
        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if ($result != '' && $status == 200) {
            $nl_result = simplexml_load_string($result);

            return $nl_result;
        }

        return false;
    }

    public function VisaCheckout($order_code, $total_amount, $payment_type, $order_description, $tax_amount, $fee_shipping, $discount_amount, $return_url, $cancel_url, $buyer_fullname, $buyer_email, $buyer_mobile, $buyer_address, $array_items, $bank_code)
    {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'VISA', //Phương thức thanh toán, nhận một trong các giá trị 'VISA','ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'bank_code' => $bank_code, //Phương thức thanh toán, nhận một trong các giá trị 'VISA','ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang, //Ngôn ngữ mặc định
            'total_item' => count($array_items),
        ];
        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }

        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function PrepaidVisaCheckout($order_code, $total_amount, $payment_type, $order_description, $tax_amount, $fee_shipping, $discount_amount, $return_url, $cancel_url, $buyer_fullname, $buyer_email, $buyer_mobile, $buyer_address, $array_items, $bank_code)
    {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'CREDIT_CARD_PREPAID', //Phương thức thanh toán, nhận một trong các giá trị 'VISA','ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'bank_code' => $bank_code, //Phương thức thanh toán, nhận một trong các giá trị 'VISA','ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang, //Ngôn ngữ mặc định
            'total_item' => count($array_items),
        ];

        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }

        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function BankCheckout($order_code, $total_amount, $bank_code, $payment_type, $order_description, $tax_amount, $fee_shipping, $discount_amount, $return_url, $cancel_url, $buyer_fullname, $buyer_email, $buyer_mobile, $buyer_address, $array_items)
    {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'ATM_ONLINE', //Phương thức thanh toán, nhận một trong các giá trị 'ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'bank_code' => $bank_code, //Mã Ngân hàng
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang, //Ngôn ngữ mặc định
            'total_item' => count($array_items),
        ];

        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }

        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function BankOfflineCheckout($order_code, $total_amount, $bank_code, $payment_type, $order_description, $tax_amount, $fee_shipping, $discount_amount, $return_url, $cancel_url, $buyer_fullname, $buyer_email, $buyer_mobile, $buyer_address, $array_items)
    {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'ATM_OFFLINE', //Phương thức thanh toán, nhận một trong các giá trị 'ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'bank_code' => $bank_code, //Mã Ngân hàng
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang, //Ngôn ngữ mặc định
            'total_item' => count($array_items),
        ];

        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }
        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function officeBankCheckout($order_code, $total_amount, $bank_code, $payment_type, $order_description, $tax_amount, $fee_shipping, $discount_amount, $return_url, $cancel_url, $buyer_fullname, $buyer_email, $buyer_mobile, $buyer_address, $array_items)
    {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'NH_OFFLINE', //Phương thức thanh toán, nhận một trong các giá trị 'ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'bank_code' => $bank_code, //Mã Ngân hàng
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang, //Ngôn ngữ mặc định
            'total_item' => count($array_items),
        ];

        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }
        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function TTVPCheckout($order_code, $total_amount, $bank_code, $payment_type, $order_description, $tax_amount, $fee_shipping, $discount_amount, $return_url, $cancel_url, $buyer_fullname, $buyer_email, $buyer_mobile, $buyer_address, $array_items)
    {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'ATM_ONLINE', //Phương thức thanh toán, nhận một trong các giá trị 'ATM_ONLINE', 'ATM_OFFLINE' hoặc 'NH_OFFLINE'
            'bank_code' => $bank_code, //Mã Ngân hàng
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang, //Ngôn ngữ mặc định
            'total_item' => count($array_items),
        ];

        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }

        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function NLCheckout(
        $order_code,
        $total_amount,
        $payment_type,
        $order_description,
        $tax_amount,
        $fee_shipping,
        $discount_amount,
        $return_url,
        $cancel_url,
        $buyer_fullname,
        $buyer_email,
        $buyer_mobile,
        $buyer_address,
        $array_items
    ) {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'NL', //Phương thức thanh toán
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang, //Ngôn ngữ mặc định
            'total_item' => count($array_items), //Tổng số sản phẩm trong đơn hàng
        ];
        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }

        //die($post_field);
        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function IBCheckout($order_code, $total_amount, $bank_code, $payment_type, $order_description, $tax_amount, $fee_shipping, $discount_amount, $return_url, $cancel_url, $buyer_fullname, $buyer_email, $buyer_mobile, $buyer_address, $array_items)
    {
        $params = [
            'cur_code' => $this->cur_code,
            'function' => 'SetExpressCheckout',
            'version' => $this->version,
            'merchant_id' => $this->merchant_id, //Mã merchant khai báo tại NganLuong.vn
            'receiver_email' => $this->receiver_email,
            'merchant_password' => md5($this->merchant_password), //MD5(Mật khẩu kết nối giữa merchant và NganLuong.vn)
            'order_code' => $order_code, //Mã hóa đơn do website bán hàng sinh ra
            'total_amount' => $total_amount, //Tổng số tiền của hóa đơn
            'payment_method' => 'IB_ONLINE', //Phương thức thanh toán
            'bank_code' => $bank_code,
            'payment_type' => $payment_type, //Kiểu giao dịch: 1 - Ngay; 2 - Tạm giữ; Nếu không truyền hoặc bằng rỗng thì lấy theo chính sách của NganLuong.vn
            'order_description' => $order_description, //Mô tả đơn hàng
            'tax_amount' => $tax_amount, //Tổng số tiền thuế
            'fee_shipping' => $fee_shipping, //Phí vận chuyển
            'discount_amount' => $discount_amount, //Số tiền giảm giá
            'return_url' => $return_url, //Địa chỉ website nhận thông báo giao dịch thành công
            'cancel_url' => $cancel_url, //Địa chỉ website nhận "Hủy giao dịch"
            'buyer_fullname' => $buyer_fullname, //Tên người mua hàng
            'buyer_email' => $buyer_email, //Địa chỉ Email người mua
            'buyer_mobile' => $buyer_mobile, //Điện thoại người mua
            'buyer_address' => $buyer_address, //Địa chỉ người mua hàng
            'lang_code' => $this->lang,
            'total_item' => count($array_items),
        ];
        $post_field = '';
        foreach ($params as $key => $value) {
            if ($post_field != '') {
                $post_field .= '&';
            }

            $post_field .= $key.'='.$value;
        }
        if (count($array_items) > 0) {
            foreach ($array_items as $array_item) {
                foreach ($array_item as $key => $value) {
                    if ($post_field != '') {
                        $post_field .= '&';
                    }

                    $post_field .= $key.'='.$value;
                }
            }
        }

        $nl_result = $this->CheckoutCall($post_field);

        return $nl_result;
    }

    public function CheckoutCall($post_field)
    {
        $nl_result = null;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url_api);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, !is_local_env() ? 2 : 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_field);
        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if ($result != '' && $status == 200) {
            $xml_result = str_replace('&', '&amp;', (string) $result);
            $nl_result = simplexml_load_string($xml_result);
            $nl_result->error_message = $this->GetErrorMessage($nl_result->error_code);
        } else {
            $nl_result->error_message = $error;
        }

        return $nl_result;
    }

    private function GetErrorMessage($error_code)
    {
        $arrCode = [
            '00' => 'Success',
            '99' => 'Undefined Error',
            '06' => 'The merchant code does not exist or is locked',
            '02' => 'Access IP address is denied',
            '03' => 'The checksum code is incorrect, access is denied',
            '04' => 'The merchant API call name is invalid (does not exist)',
            '05' => 'Wrong version of API',
            '07' => 'Wrong merchant password',
            '08' => 'The receiving email address does not exist',
            '09' => 'Receipt account is blocked transaction',
            '10' => 'Invalid order code',
            '11' => 'Invalide Total Amount',
            '12' => 'Invalid Currency',
            '29' => 'Token not exist',
            '80' => 'Order can’t create',
            '81' => 'Order haven’t paid yet',
            '110' => 'This is not main receiver email',
            '111' => 'Receiver email has been locked',
            '113' => 'Receiver account is not digital merchant account',
            '114' => 'Transaction is not completed',
            '115' => 'Transaction is cancelled',
            '118' => 'Invalid tax_amount',
            '119' => 'Invalid discount_amount',
            '120' => 'Invalid fee_shipping',
            '121' => 'Invalid return_url',
            '122' => 'Invalid cancel_url',
            '123' => 'Invalid items',
            '124' => 'Invalid transation_info',
            '125' => 'Invalid quantity',
            '126' => 'Invalid order_description',
            '127' => 'Invalid affiliate_code',
            '128' => 'Invalid time_limit',
            '129' => 'Invalid buyer_fullname',
            '130' => 'Invalid buyer_email',
            '131' => 'Invalid buyer_mobile',
            '132' => 'Invalid buyer_address',
            '133' => 'Invalid total_item',
            '134' => 'Invalid payment_method, bank_code',
            '135' => 'Error connect to the bank',
            '140' => 'Cant pay the installment payment', ];

        return $arrCode[(string) $error_code];
    }
}
