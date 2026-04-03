<x-mail::message>
# Your post has been published

Hello {{ $post->author->name }},

**{{ $post->title }}** is now published and visible on the blog (when the publish date is current).

<x-mail::button :url="$url">
View Post
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
