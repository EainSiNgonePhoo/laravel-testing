<x-layout>

    <div class="card bg-neutral-50 p-6">
        <div>
            {{ $idea->description }}
        </div>

        <div class="mt-6">
            <a href="/ideas/{{ $idea->id }}/edit"
                class="btn btn-primary mb-4">Edit</a>
                
            </div>
            <x-idea-card href="/">
                Related example idea card

            </x-idea-card>
    </div>
</x-layout>
