@extends('components.layout')
@section('content')

{{--
    Мы оборачиваем почти все содержимое в одну большую форму.
    Динамически меняем action и метод в зависимости от того, создаем мы статью или редактируем.
--}}
<form
    method="POST"
    action="{{ isset($article) ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
    enctype="multipart/form-data" {{-- Обязательно для загрузки файлов --}}>

    @if ($errors->any())
    <div class="alert alert-danger" style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
        <strong>Упс! Проверьте введенные данные:</strong>
        <ul style="margin-top: 10px; margin-left: 20px;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @csrf {{-- Защита --}}
    @if(isset($article))
    @method('PUT') {{-- Указываем, что это обновление --}}
    @endif

    <!-- content -->
    <aside class="content__str">
        <div class="content__news">
            <div class="content__h2 new__str">
                {{-- ШАГ 1: Заменяем заголовок на поле ввода --}}
                <label for="name" style="font-size: 14px; color: #666;">Заголовок статьи</label>
                <input type="text" id="name" name="name" value="{{ old('name', $article->name ?? '') }}" required style="width: 100%; font-size: 24px; padding: 10px; border: 1px solid #ccc;">
            </div>

            <div class="content__news-div">
                @if(isset($article))
                {{-- Этот блок будет показан только на странице редактирования --}}
                <img src="{{asset('imges\logo\clock.svg')}}" alt="время" class="card_img article_card-img">
                <p>{{ $article->created_at->format('d.m.Y') }}</p>
                @endif

                <img src="{{asset('imges\logo\author.svg')}}" alt="автор" class="card_img article_card-img">
                <input type="text" name="author" value="{{ old('author', isset($article) ? $article->author : 'Admin') }}" placeholder="Имя автора" required style="padding: 5px; border: 1px solid #ccc;">

                {{-- ШАГ 2: Заменяем отображение категории на выпадающий список --}}
                <img src="{{asset('imges/logo/notebook.svg')}}" alt="категория" class="article_card-img">
                <select name="category_id" id="category_id" required style="padding: 5px; border: 1px solid #ccc;">
                    <option value="">Выберите категорию</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @if(old('category_id', $article->category_id ?? '') == $category->id) selected @endif
                        >
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="content__news-div-div">
                {{-- ШАГ 3: Добавляем поле для загрузки обложки --}}
                <div class="content__news-div__content">
                    @if(isset($article) && $article->cover)
                    <p>Текущая обложка:</p>
                    <img src="{{ asset('storage/' . $article->cover) }}" alt="обложка" style="max-width: 300px; margin-bottom: 15px;">
                    @endif
                    <label for="cover">{{ isset($article) ? 'Загрузить новую обложку (необязательно)' : 'Загрузить обложку' }}</label>
                    <input type="file" id="cover" name="cover" style="display: block; margin-top: 5px;">
                </div>

                {{-- ШАГ 4: Заменяем текст на поле редактирования --}}
                <div class="content__news-div-div__p">
                    <label for="text-editor" style="display: block; margin-bottom: 10px; font-weight: bold;">Текст статьи</label>
                    <div class="text-editor-buttons" style="margin-bottom: 5px;">
                        <button type="button" id="add-p" style="padding: 5px 10px;">Абзац &lt;p&gt;</button>
                        <button type="button" id="add-h3" style="padding: 5px 10px;">Заголовок &lt;h3&gt;</button>
                    </div>
                    <textarea name="text" id="text-editor" cols="30" rows="20" required style="width: 100%; padding: 10px; border: 1px solid #ccc;">{{ old('text', $article->text ?? '') }}</textarea>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label for="tags">Теги (выберите существующие или введите новые)</label>
                    <select id="tags" name="tags[]" multiple>
                        {{-- Сюда мы загрузим все существующие теги --}}
                        @foreach($allTags as $tag)
                        <option value="{{ $tag->id }}"
                            {{-- Проверяем, есть ли этот тег среди старых данных или уже привязанных к статье --}}
                            @if( in_array(
                            $tag->id,
                            old('tags', isset($article) ? $article->tags->pluck('id')->toArray() : [])
                            )
                            )
                            selected
                            @endif
                            >
                            {{ $tag->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- ШАГ 5: Добавляем кнопку сохранения --}}
                <div style="text-align: center; margin-top: 30px;">
                    <button type="submit" style="padding: 15px 30px; font-size: 18px; background-color: #28a745; color: white; border: none; cursor: pointer;">
                        {{ isset($article) ? 'Обновить статью' : 'Создать статью' }}
                    </button>
                </div>

                {{-- ШАГ 6: Все ненужные блоки (теги, ссылки, комментарии) мы просто удалили --}}
            </div>
        </div>
    </aside>
    <!-- content -->
</form>

{{-- Наш JavaScript для кнопок --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const textarea = document.getElementById('text-editor');

        function wrapText(tag) {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            const newText = `<${tag}>${selectedText}</${tag}>\n`; // Добавляем перенос строки для удобства

            textarea.setRangeText(newText, start, end, 'select');
            textarea.focus();
        }

        document.getElementById('add-p').addEventListener('click', () => wrapText('p'));
        document.getElementById('add-h3').addEventListener('click', () => wrapText('h3'));

        new TomSelect('#tags', {
            create: true, // Разрешить создание новых тегов
            persist: false, // Не сохранять новые опции в выпадающем списке навсегда
            createOnBlur: true // Создавать новый тег при потере фокуса
        });
    });
</script>

@endsection