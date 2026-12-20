# Simple Livewire Modals

Simple, accessible modals for Laravel + Livewire 4, styled with Tailwind CSS 4.

- Built on the native `<dialog>` element (focus handling, top layer, backdrop).
- Mount each modal as a regular Livewire component. Alpine is supplied by Livewire.
- Closes with the close button, Escape or a click on the backdrop.
- Locks page scroll while open and respects `prefers-reduced-motion`.
- One modal open at a time.

## Requirements

- PHP 8.3+
- Laravel 12 or 13
- Livewire 4
- Tailwind CSS 4

## Installation

```bash
composer require andersstaleker/simple-livewire-modals
```

The service provider is registered automatically.

Import the stylesheet after Tailwind in your CSS entry, e.g. `resources/css/app.css`:

```css
@import "tailwindcss";
@import "../../vendor/andersstaleker/simple-livewire-modals/resources/css/simple-livewire-modals.css";
```

## Usage

### 1. Create a Livewire modal

Extend `SimpleLivewireModal` and call `openModal()` once the component state is ready, and `closeModal()` after a successful action.

```php
use Andersstaleker\SimpleLivewireModals\SimpleLivewireModal;
use App\Models\Post;
use Livewire\Attributes\On;

class EditPost extends SimpleLivewireModal
{
    public ?Post $post = null;

    #[On('edit-post')]
    public function open(Post $post): void
    {
        $this->post = $post;
        $this->openModal();
    }

    public function save(): void
    {
        // validate and persist...

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.edit-post');
    }
}
```

Use the dialog as the single root element of its view (`resources/views/livewire/edit-post.blade.php`):

```blade
<x-simple-livewire-modals::dialog title="Edit post">
    @if ($post)
        <form wire:submit="save" class="p-6">
            <p>{{ $post->title }}</p>
            <button type="submit">Save</button>
        </form>
    @endif
</x-simple-livewire-modals::dialog>
```

`title` is shown in the header and used as the dialog's accessible name. Extra attributes are applied to the `<dialog>` when it mounts. Livewire updates the contents without changing the dialog's native open state.

### 2. Mount the modal on the page

```blade
<livewire:edit-post />
```

### 3. Open it

Dispatch whatever event your component listens for, e.g. from a button:

```blade
<button wire:click="$dispatch('edit-post', { post: {{ $post->id }} })">Edit</button>
```

The open and close events are handled by the component's own dialog, so several modals can live on the same page.

## Customization

- **Width:** pass a class to the dialog in the modal view, e.g. `<x-simple-livewire-modals::dialog title="Edit post" class="max-w-2xl">`.
- **Styles:** override the `.slm-modal`, `.slm-modal-header`, `.slm-modal-title` and `.slm-modal-close` classes in your own CSS.
- **Translations:** the close button label is translated (`en`, `sv`). Override it in `lang/vendor/simple-livewire-modals/{locale}/modal.php`.

## License

MIT. See [LICENSE](LICENSE).
