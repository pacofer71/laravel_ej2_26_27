@props(['nombreError'])
@error($nombreError)
<p class="mt-1 italic text-red-600 text-sm">*** {{$message}}</p>    
@enderror