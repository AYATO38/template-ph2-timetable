<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>授業の一覧 | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
  <header class="bg-[#1f3a5f] text-white">
    <div class="max-w-5xl mx-auto px-4 py-4">
      <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
      <h1 class="mt-1 text-xl font-bold">授業の一覧</h1>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 py-6">
    {{-- 授業名・担当教員名で探すフォーム（GET なので、URL が /courses?q=... になる） --}}
    <form method="GET" action="/courses" class="mb-3 flex gap-2">
      <input type="text" name="q" value="{{ $q }}" placeholder="授業名・担当教員名" class="flex-1 border border-slate-300 rounded px-3 py-2 text-sm">
      {{-- タグで絞り込んでいるときは、キーワードで検索してもタグの絞り込みを保つ --}}
      @if ($tagId)
        <input type="hidden" name="tag" value="{{ $tagId }}">
      @endif
      <button type="submit" class="bg-[#1f3a5f] text-white text-sm rounded px-4 py-2">検索</button>
    </form>

    {{-- タグで絞り込むリンク（キーワードは保ったまま） --}}
    <div class="mb-4 flex flex-wrap items-center gap-2 text-sm">
      <span class="text-slate-500">タグ：</span>
      <a href="/courses?{{ http_build_query(array_filter(['q' => $q])) }}"
         class="rounded-full px-3 py-1 border {{ $tagId ? 'border-slate-300 bg-white text-slate-600' : 'border-[#1f3a5f] bg-[#1f3a5f] text-white' }}">すべて</a>
      @foreach ($tags as $tag)
        <a href="/courses?{{ http_build_query(array_filter(['q' => $q, 'tag' => $tag->id])) }}"
           class="rounded-full px-3 py-1 border {{ (int) $tagId === $tag->id ? 'border-[#1f3a5f] bg-[#1f3a5f] text-white' : 'border-slate-300 bg-white text-slate-600' }}">{{ $tag->name }}</a>
      @endforeach
    </div>

    {{-- 登録できなかったとき（同じ曜日・時限に授業がある など）のメッセージ --}}
    @error('course_id')
      <p class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded px-4 py-3">{{ $message }}</p>
    @enderror

    <section class="bg-white border border-slate-200 rounded-lg">
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-700">
          <thead class="bg-slate-50 text-slate-600">
            <tr>
              <th class="px-4 py-2 font-medium whitespace-nowrap">気になる</th>
              <th class="px-4 py-2 font-medium whitespace-nowrap">曜日</th>
              <th class="px-4 py-2 font-medium whitespace-nowrap">時限</th>
              <th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th>
              <th class="px-4 py-2 font-medium whitespace-nowrap">タグ</th>
              <th class="px-4 py-2 font-medium whitespace-nowrap">担当教員</th>
              <th class="px-4 py-2 font-medium whitespace-nowrap">教室</th>
              <th class="px-4 py-2 font-medium whitespace-nowrap">時間割</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($courses as $course)
              <tr class="border-t border-slate-200">
                <td class="px-4 py-2 whitespace-nowrap">
                  {{-- 自分が「気になる」に入れていれば★（押すと解除）、入れていなければ☆（押すと追加） --}}
                  <form method="POST" action="/courses/{{ $course->id }}/favorite" class="inline">
                    @csrf
                    @if ($course->is_favorite)
                      @method('DELETE')
                      <button type="submit" class="text-lg text-amber-500" title="気になるから外す">★</button>
                    @else
                      <button type="submit" class="text-lg text-slate-400" title="気になるに入れる">☆</button>
                    @endif
                  </form>
                  {{-- 「気になる」に入れている人の数 --}}
                  <span class="text-xs text-slate-500">{{ $course->favored_by_count }}</span>
                </td>
                <td class="px-4 py-2 whitespace-nowrap">{{ $dayNames[$course->day] }}</td>
                <td class="px-4 py-2 whitespace-nowrap">{{ $course->period }}</td>
                <td class="px-4 py-2 whitespace-nowrap">
                  <a href="/courses/{{ $course->id }}" class="text-[#1f3a5f] underline">{{ $course->name }}</a>
                </td>
                <td class="px-4 py-2">
                  {{-- タグを押すと、そのタグで絞り込む --}}
                  @foreach ($course->tags as $tag)
                    <a href="/courses?{{ http_build_query(array_filter(['q' => $q, 'tag' => $tag->id])) }}"
                      class="inline-block mr-1 mb-1 bg-blue-50 text-[#1f3a5f] text-xs rounded px-2 py-0.5">{{ $tag->name }}</a>
                  @endforeach
                </td>
                <td class="px-4 py-2 whitespace-nowrap">{{ $course->teacher ?? '-' }}</td>
                <td class="px-4 py-2 whitespace-nowrap">{{ $course->room }}</td>
                <td class="px-4 py-2 whitespace-nowrap">
                  {{-- この授業を指す時間割の行があれば「登録済み」、なければ登録ボタン --}}
                  @if ($course->entries->isNotEmpty())
                    <span class="inline-block bg-slate-200 text-slate-600 text-xs rounded px-2 py-1">登録済み</span>
                  @else
                    <form method="POST" action="/entries" class="inline">
                      @csrf
                      <input type="hidden" name="course_id" value="{{ $course->id }}">
                      <button type="submit" class="bg-[#1f3a5f] text-white text-xs rounded px-3 py-1">登録</button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="px-4 py-6 text-slate-500">条件に合う授業はありません。</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>