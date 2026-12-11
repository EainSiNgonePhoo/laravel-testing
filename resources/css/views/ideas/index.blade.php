<x-layout>
    <div class="mx-auto max-w-[1500px] w-100">

        @if ($ideas->count())
            <div class="mt-6 text-white ">
         
                <ul class="mt-6">
                    @foreach ($ideas as $idea)
                        <x-idea-card />
                    @endforeach
                </ul>
            </div>
        @else
            <p>NO Idea yet. <a href="/ideas/create" class="underline">Create a new one</a></p>
        @endif

    </div>


</x-layout>
