<?php

namespace App\Orchid\Screens\Category;

use App\Models\Category;
use App\Support\SiteViewData;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Picture;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class CategoryCreateScreen extends Screen
{
    /**
     * Query data.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [];
    }

    /**
     * Display header name.
     */
    public function name(): ?string
    {
        return 'Создание категории';
    }

    /**
     * Button commands.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * Views.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::rows([

                Input::make('title')
                    ->title('Заголовок')
                    ->help('Заголовок категории')
                    ->required()
                    ->horizontal(),

                Input::make('showed_title')
                    ->title('Заголовок выводимый')
                    ->help('Заголовок категории выводимый')
                    ->horizontal(),

                Switcher::make('in_main')
                    ->value(true)
                    ->sendTrueOrFalse()
                    ->title('Вывод на главной странице')
                    ->placeholder('Показывать на главной странице')
                    ->help('Показывать категорию на главной странице')
                    ->horizontal(),

                Input::make('slug')
                    ->title('Окончание ссылки')
                    ->help('Slug категории')
                    ->horizontal(),

                Input::make('order')
                    ->type('number')
                    ->value(100)
                    ->title('Порядок сортировки')
                    ->help('Чем меньше число, тем выше категория в списке')
                    ->required()
                    ->horizontal(),

                Picture::make('img')->title('Изображение')->storage('public')->targetRelativeUrl(),

                Quill::make('description')->title('Описание'),

                Button::make('Добавить категорию')->method('save_info')->type(Color::SUCCESS()),
            ]),
        ];
    }

    public function save_info(Request $request)
    {

        $new_data = $request->validate([
            'title' => ['required', 'string'],
            'slug' => [],
            'img' => [],
            'in_main' => [],
            'showed_title' => [],
            'description' => [],
            'order' => ['required', 'integer'],
        ]);

        Category::create($new_data);
        SiteViewData::flush();

        Toast::info('Категория добавлена');

        return redirect()->route('platform.category');
    }
}
