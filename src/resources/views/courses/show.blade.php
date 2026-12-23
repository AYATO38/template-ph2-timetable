<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $course->name }} | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
  <header class="bg-[#1f3a5f] text-white">
    <div class="max-w-3xl mx-auto px-4 py-4">
      <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
      <h1 class="mt-1 text-xl font-bold">{{ $course->name }}</h1>
    </div>
  </header>

  <main class="max-w-3xl mx-auto px-4 py-6 space-y-6">
    <a href="/courses" class="text-sm text-[#1f3a5f] underline">授業の一覧に戻る</a>

    {{-- 授業の詳細 --}}
    <section class="bg-white border border-slate-200 rounded-lg p-5 text-sm">
      <dl class="grid grid-cols-[6rem_1fr] gap-y-2">
        <dt class="text-slate-500">曜日・時限</dt>
        <dd>{{ $dayNames[$course->day] }}曜 {{ $course->period }}限</dd>
        <dt class="text-slate-500">担当教員</dt>
        <dd>{{ $course->teacher ?? '-' }}</dd>
        <dt class="text-slate-500">教室</dt>
        <dd>{{ $course->room }}</dd>
        <dt class="text-slate-500">単位</dt>
        <dd>{{ $course->credits }}</dd>
                <dt class="text-slate-500">タグ</dt>
        <dd>
          @forelse ($course->tags as $tag)
            <a href="/courses?tag={{ $tag->id }}" class="inline-block mr-1 bg-blue-50 text-[#1f3a5f] text-xs rounded px-2 py-0.5">{{ $tag->name }}</a>
          @empty
            <span class="text-slate-400">なし</span>
          @endforelse
        </dd>
      </dl>
    </section>

    {{-- この授業を時間割に登録している学生（名前だけを出す。メールアドレスなどは出さない） --}}
    <section class="bg-white border border-slate-200 rounded-lg">
      <h2 class="px-5 pt-4 pb-3 border-b border-slate-200 text-base font-bold">
        受講者 <span class="text-sm font-normal text-slate-500">{{ $students->count() }}人</span>
      </h2>
      @if ($students->isEmpty())
        <p class="px-5 py-6 text-sm text-slate-500">まだこの授業を登録している学生はいません。</p>
      @else
        <ul class="px-5 py-4 flex flex-wrap gap-2 text-sm">
          @foreach ($students as $student)
            <li class="bg-slate-100 rounded px-3 py-1">{{ $student->name }}</li>
          @endforeach
        </ul>
      @endif
    </section>

    {{-- レビューを書くフォーム --}}
    <section class="bg-white border border-slate-200 rounded-lg p-5">
      <h2 class="text-base font-bold">レビューを書く</h2>
      <form method="POST" action="/courses/{{ $course->id }}/reviews" class="mt-3 space-y-2">
        @csrf
        <textarea name="body" rows="4" class="w-full border border-slate-300 rounded p-2 text-sm">{{ is_string(old('body')) ? old('body') : '' }}</textarea>
        @error('body')
          <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
        <button type="submit" class="bg-[#1f3a5f] text-white text-sm rounded px-4 py-2">投稿する</button>
      </form>
    </section>

    {{-- レビューの一覧 --}}
    <section class="bg-white border border-slate-200 rounded-lg">
      <h2 class="px-5 pt-4 pb-3 border-b border-slate-200 text-base font-bold">レビュー</h2>
      @if ($reviews->isEmpty())
        <p class="px-5 py-6 text-sm text-slate-500">まだレビューはありません。</p>
      @else
        <ul>
          @foreach ($reviews as $review)
            <li class="px-5 py-4 border-t border-slate-200 first:border-t-0">
              <p class="text-xs text-slate-500">{{ $review->user->name }}・{{ $review->created_at->format('Y.m.d H:i') }}</p>
              {{-- {{ }} はHTMLのタグを文字のまま出す（タグとして動かない） --}}
              <p class="mt-1 text-sm whitespace-pre-line">{{ $review->body }}</p>
                            {{-- 自分のレビューにだけ削除ボタンを出す（本当に止めるのはサーバー側のポリシー） --}}
              @if ($review->user_id === auth()->id())
                <form method="POST" action="/reviews/{{ $review->id }}" class="mt-2">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-xs text-red-600 underline">削除</button>
                </form>
              @endif
            </li>
          @endforeach
        </ul>
      @endif
    </section>
  </main>
</body>
</html>