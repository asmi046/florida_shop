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

class CategoryEditScreen extends Screen
{
    /**
     * Query data.
     *
     * @return array
     */
    public $category;

    public function query($id): iterable
    {
        return [
            'category' => Category::where('id', $id)->first(),
        ];
    }

    /**
     * Display header name.
     */
    public function name(): ?string
    {
        return 'Редактирование категории: '.$this->category->title;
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
                    ->value($this->category->title)
                    ->help('Заголовок категории')
                    ->required()
                    ->horizontal(),

                Input::make('showed_title')
                    ->title('Заголовок выводимый')
                    ->value($this->category->showed_title)
                    ->help('Заголовок категории выводимый')
                    ->horizontal(),

                Switcher::make('in_main')
                    ->value($this->category->in_main)
                    ->sendTrueOrFalse()
                    ->title('Вывод на главной странице')
                    ->placeholder('Показывать на главной странице')
                    ->help('Показывать категорию на главной странице')
                    ->horizontal(),

                Input::make('slug')
                    ->title('Окончание ссылки')
                    ->value($this->category->slug)
                    ->help('Slug категории')
                    ->horizontal(),

                Input::make('order')
                    ->type('number')
                    ->value($this->category->order)
                    ->title('Порядок сортировки')
                    ->help('Чем меньше число, тем выше категория в списке')
                    ->required()
                    ->horizontal(),

                Picture::make('img')->title('Изображение')->storage('public')->targetRelativeUrl()->value($this->category->img),

                Quill::make('description')->title('Описание')->value($this->category->description),

                Input::make('seo_title')
                    ->title('SEO заголовок')
                    ->value($this->category->seo_title)
                    ->help('Заголовок для поисковых систем')
                    ->horizontal(),

                Input::make('seo_description')
                    ->title('SEO описание')
                    ->value($this->category->seo_description)
                    ->help('Описание для поисковых систем')
                    ->horizontal(),

                Button::make('Сохранить')->method('save_info')->type(Color::SUCCESS()),
            ]),
        ];
    }

    public function save_info(Category $category, Request $request)
    {

        $new_data = $request->validate([
            'title' => ['required', 'string'],
            'slug' => ['required', 'string'],
            'img' => [],
            'in_main' => [],
            'showed_title' => [],
            'description' => [],
            'order' => ['required', 'integer'],
            'seo_title' => ['nullable', 'string'],
            'seo_description' => ['nullable', 'string'],
        ]);

        Category::where('id', $this->category->id)->update($new_data);
        SiteViewData::flush();
        Toast::info('Категория сохранена');
    }
}
