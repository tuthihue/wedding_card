<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Wish;

class WishController extends Controller {
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('/');
        if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
            http_response_code(419); exit('Phiên gửi lời chúc đã hết hạn. Vui lòng tải lại trang.');
        }
        // Honeypot chống spam tự động
        if (!empty($_POST['website'] ?? '')) $this->redirect('/#wishes');

        $nickname = trim(strip_tags($_POST['nickname'] ?? ''));
        $message = trim(strip_tags($_POST['message'] ?? ''));
        if ($nickname === '' || mb_strlen($nickname) > 40 || $message === '' || mb_strlen($message) > 500) {
            $_SESSION['wish_error'] = 'Vui lòng nhập biệt danh (tối đa 40 ký tự) và lời chúc (tối đa 500 ký tự).';
            $this->redirect('/#wishes');
        }
        Wish::create($nickname, $message);
        $_SESSION['wish_success'] = 'Lời chúc của bạn đã được gửi. Cảm ơn bạn thật nhiều!';
        $this->redirect('/#wishes');
    }
}
