<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ユーザー登録の画面を表示する
    public function showRegister()
    {
        return view('auth.register');
    }

    // 入力をチェックしてユーザーを登録し、そのままログインした状態で時間割へ移る
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => '名前を入力してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスの形式で入力してください',
            'email.unique' => 'このメールアドレスはすでに登録されています',
            'password.required' => 'パスワードは8文字以上で入力してください',
            'password.min' => 'パスワードは8文字以上で入力してください',
            'password.confirmed' => 'パスワードが確認用と一致しません',
        ]);

        // User モデルの casts で password は 'hashed' になっているので、保存するときにハッシュ値に変わる
        $user = User::create($validated);

        Auth::login($user);
        // ログインの前後でセッション ID を変える（セッション固定化攻撃を防ぐ）
        $request->session()->regenerate();

        return redirect('/entries');
    }

    // ログインの画面を表示する
    public function showLogin()
    {
        return view('auth.login');
    }

    // メールアドレスとパスワードを照らし合わせてログインする
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'メールアドレスを入力してください',
            'password.required' => 'メールアドレスかパスワードが違います',
        ]);

        // Auth::attempt は、入力されたパスワードと保存されたハッシュ値を照らし合わせる
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/entries');
        }

        // どちらが違ったかは伝えない。入力したメールアドレスだけはフォームに残す
        return back()
            ->withErrors(['email' => 'メールアドレスかパスワードが違います'])
            ->onlyInput('email');
    }

    // ログアウトして、ログイン画面へ戻る
    public function logout(Request $request)
    {
        Auth::logout();
        // 古いセッションを捨てて、CSRF トークンも作り直す
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
