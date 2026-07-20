<h1>学生一覧画面</h1>

<a href="{{ route('students.create') }}">➕ 学生の新規登録</a>
<hr>
<form id="search-form" action="{{ route('students.index') }}" method="GET">
    <input type="text" name="search" id="search-input" placeholder="学生名を入力" value="{{ request('search') }}">
    <button type="submit">検索</button>

    @if(request('search'))
        <a href="{{ route('students.index') }}">検索をクリア</a>
    @endif
</form>
<br>
<div>
    並び替え（学年）：
    <a href="#" class="sort-link" data-sort="asc">▲ 学年の低い順（昇順）</a> ｜ 
    <a href="#" class="sort-link" data-sort="desc">▼ 学年の高い順（降順）</a>
</div>
<br>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>学生名</th>
            <th>学年</th>
            <th>操作</th> 
        </tr>
    </thead>
    <tbody id="student-table-body">
        @foreach ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->grade }}</td>
                <td>
                    <a href="{{ route('students.show', ['student' => $student->id]) }}">詳細</a>
                    <form action="{{ route('students.destroy', ['student' => $student->id]) }}" method="POST" style="display:inline;">
                    <a href="{{ route('students.edit', ['student' => $student->id]) }}">編集</a>
                     @csrf
                     @method('DELETE')
                     <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
                     </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<script>
const searchForm = document.getElementById('search-form');
if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const searchWord = document.getElementById('search-input').value;
        executeAjax(searchWord, '');
    });
}
document.querySelectorAll('.sort-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const sortOrder = this.getAttribute('data-sort');
        const searchWord = document.getElementById('search-input').value;
        executeAjax(searchWord, sortOrder);
    });
});
function executeAjax(search, sort) {
    fetch(`{{ route("students.index") }}?search=${encodeURIComponent(search)}&sort=${sort}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const tbody = document.getElementById('student-table-body');
        if (tbody) {
            tbody.innerHTML = '';
            data.students.forEach(student => {
                const row = `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.grade}</td>
                        <td>
                            <a href="/students/${student.id}">詳細</a>
                            <a href="/students/${student.id}/edit">編集</a>
                            <form action="/students/${student.id}" method="POST" style="display:inline;">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
                            </form>
                        </td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', row);
            });
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
