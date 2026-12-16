<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ログイン | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
  <header class="bg-[#1f3a5f] text-white">
    <div class="max-w-5xl mx-auto px-4 py-4">
      <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
      <h1 class="mt-1 text-xl font-bold">ログイン</h1>
    </div>
  </header>

  <main class="max-w-md mx-auto px-4 py-6">
    <section class="bg-white border border-slate-200 rounded-lg p-5">
      <form method="POST" action="/login" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-sm font-medium text-slate-700">メールアドレス</label>
          <input id="email" type="text" name="email" class="mt-1 w-full border border-slate-300 rounded px-3 py-2" value="{{ old('email') }}">
          @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-slate-700">パスワード</label>
          <input id="password" type="password" name="password" class="mt-1 w-full border border-slate-300 rounded px-3 py-2">
          @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="bg-[#1f3a5f] text-white text-sm font-medium rounded px-4 py-2">ログインする</button>
      </form>

      <p class="mt-4 text-sm text-slate-600">はじめての方は <a href="/register" class="text-blue-700 underline">ユーザー登録</a></p>
    </section>
  </main>
</body>
</html>
