<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostsController extends Controller
{


  public function index()
  {
    $posts = Post::all();
    return view('post.index', compact('posts'));
  }


  public function show($id)
   {
       $post = Post::findOrFail($id);
       return view('post.show', compact('post'));
   }

   public function create()
   {
     return view('post.create');
   }


   public function store()
   {
     $data = request()->validate([
       'title' => 'string',
       'message' => 'string',
       'imgURL' => 'string'
     ]);
     Post::create($data);
     return redirect()->route('post.index')->with('success', 'Пост создан');
   }


   public function admin()
   {
     return view('admin');
   }


   public function edit()
   {
     return view('post.edit');
   }


   public function update()
   {
     $data = request()->validate([
      'id' => 'required|integer|exists:posts,id',
        'title' => 'nullable|string|max:255',
       'message' => 'nullable|string',
       'imgURL' => 'nullable|url',
     ]);

     $post = Post::findOrFail($data['id']);

     if (!$post)
     {
       return redirect()->route('/posts/edit')->with('info', 'Такого поста нет');
     }

     if (request()->filled('title')) {
       $post->title = $data['title'];
     }

     if (request()->filled('message')) {
       $post->message = $data['message'];
     }

     if (request()->filled('imgURL')) {
       $post->imgURL = $data['imgURL'];
     }

     $post->save();

     return redirect()->route('post.index')->with('success', 'Пост обновлён');
   }


   public function find()
   {
     return view('post.find');
   }


   public function read()
   {
       request()->validate([
           'id' => 'required|integer|exists:posts,id',
       ]);

       return redirect()->route('post.show', request()->id);
   }


   public function deletePage()
   {
     return view('post.delete');
   }


   public function destroy()
   {
     request()->validate([
        'id' => 'required|integer|exists:posts,id',
    ]);
    $post = Post::findOrFail(request()->id);
    $post->delete();

    return redirect()->route('post.index');
   }


   public function restorePage()
   {
     return view('post.restore');
   }


   public function restore()
   {
     request()->validate([
       'id' => 'required|integer|exists:posts,id',
     ]);

     $post = Post::withTrashed()->findOrFail(request()->id);

     if ($post->trashed())
     {
       $post->restore();
       return redirect()->route('post.index')->with('success', 'Пост восстановлен');
     }

     return redirect()->route('post.index')->with('info', 'Пост уже активен');
   }

   // show($id){$post=Post::findOrFail($id);...}
   // show(Post $post){...}
  // public function create ()
  // {
  //   $newMessage = [
  //     'title' => 'PHP',
  //     'message' => 'Bootstrap (также известен как Twitter Bootstrap) — открытый и бесплатный HTML-, CSS- и JS-фреймворк для быстрой вёрстки адаптивных дизайнов сайтов и веб-приложений. Включает в себя HTML- и CSS-шаблоны оформления для типографики, веб-форм, кнопок, меток, блоков навигации и других компонентов веб-интерфейса ',
  //     'imgURL' => 'https://repository-images.githubusercontent.com/780829988/ebc119a3-5dac-4aee-9359-c4404cbe19aa'
  //   ];
  //   Post::create($newMessage);
  //   return 'Post successful created';
  // }

  // public function admin ()
  // {
  //   $post = Post::all();
  //   return view('admin', compact('posts'));
  // }

  // public function update ()
  // {
  //   $post = Post::find(6);
  //   $post->update([
  //     'title' => 'АШОТ ТАКСИ',
  //     'message' => 'PHP (Hypertext Preprocessor) — серверный язык программирования, разработанный для создания динамических веб-страниц. В отличие от HTML и CSS, которые определяют структуру и внешний вид страницы, PHP отвечает за функциональность и взаимодействие сайта с пользователями.',
  //     'imgURL' => 'https://cms.by/local/templates/main/img/post/desc-php.jpg'
  //   ]);
  //   return 'Message successful updated';
  // }
  //
  // public function delete ()
  // {
  //   $post = Post::find(2);
  //   $post->delete();
  //   return 'Message successful deleted';
  // }
  //
  // public function restore ()
  // {
  //   $post = Post::withTrashed()->find(2);
  //   $post->restore();
  //   return 'Message sucessful restored';
  // }


  // функция которая создаёт новый элемент в БД, если
  // в БД нет таких параметров (если он уникальный), иначе
  // возвращает обратно и ничго в БД не создаёт
  // public function firstOrCreate()
  // {
  //   $anotherPost = [
  //     'title' => 'some post',
  //     'content' => 'some content',
  //     'image' => 'some_image.jpg',
  //     'likes' => 50000,
  //     'is_published' => 1,
  //   ];
  //
  //   $post = Post::firstOrCreate([
  //       'title' => 'some post'
  //       // указываем список элементов, которые не должны совпадать
  //   ],[
  //     // тут указываются аттрибуты которые будут созданы и значения
  //     'title' => 'some post',
  //     'content' => 'some content',
  //     'image' => 'some_image.jpg',
  //     'like' => 50000,
  //     'is_published' => 1,
  //   ]);
  // }

  // public function updateOrCreate()
  // {
  //   $anotherPost = [
  //     'title' => 'some post',
  //     'content' => 'some content',
  //     'image' => 'some_image.jpg',
  //     'likes' => 50000,
  //     'is_published' => 1,
  //   ];
  //
  //   $post = Post::updateOrCreate([
  //     'title' => 'some post',
  //   ], [
  //     // тут указываются аттрибуты, которые будут изменены на указ.знач.
  //     'title' => 'some post',
  //     'content' => 'some content',
  //     'image' => 'some_image.jpg',
  //     'like' => 50000,
  //     'is_published' => 1,
  //   ]);
  // }

}
