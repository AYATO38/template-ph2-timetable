<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>わたしの時間割 | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
  <header class="bg-[#1f3a5f] text-white">
    <div class="max-w-5xl mx-auto px-4 py-4 flex items-end justify-between">
      <div>
        <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
        <h1 class="mt-1 text-xl font-bold">{{ auth()->user()->name }}さんの時間割</h1>
      </div>
      <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="text-sm text-blue-100 underline">ログアウト</button>
      </form>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 py-6">
    <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
      <div class="px-5 pt-4 pb-3 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-800">登録した授業</h2>
        <p class="mt-1 text-xs text-slate-500">曜日順・時限順に並べています。</p>
      </div>

      {{-- 1件も登録されていないときは、表の代わりにメッセージを出す --}}
      @if ($entries->isEmpty())
        <p class="px-5 py-6 text-sm text-slate-500">まだ授業が登録されていません。</p>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-slate-700">
            <thead class="bg-slate-50 text-slate-600">
              <tr>
                <th class="px-4 py-2 font-medium whitespace-nowrap">曜日</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">時限</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">担当教員</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">教室</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">受講者数</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">操作</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($entries as $entry)
                <tr class="border-t border-slate-200">
                  <td class="px-4 py-2 whitespace-nowrap">{{ $dayNames[$entry->course->day] }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $entry->course->period }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $entry->course->name }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $entry->course->teacher ?? '-' }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $entry->course->room }}</td>
                  {{-- この授業を時間割に登録している学生の数（自分も含む） --}}
                  <td class="px-4 py-2 whitespace-nowrap">{{ $entry->course->students_count }}人</td>
                  <td class="px-4 py-2 whitespace-nowrap">
                    <form method="POST" action="/entries/{{ $entry->id }}" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="ml-2 text-red-600 underline">削除</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>
  </main>
</body>
</html>
