# Simple Livewire Modals

Simple, accessible modals for Laravel + Livewire 4, styled with Tailwind CSS 4.

- Built on the native `<dialog>` element (focus handling, top layer, backdrop).
- One Blade tag per modal, no JavaScript setup. Alpine is supplied by Livewire.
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

### 1. Create the modal content as a Livewire component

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

### 2. Place the frame on the page

```blade
<x-awayn-livewire-modal component="edit-post" title="Edit post" />
```

`component` is the full Livewire component name (e.g. `admin.edit-post`). `title` is shown in the header and used as the dialog's accessible name. Extra attributes are passed to the `<dialog>` element.

### 3. Open it

Dispatch whatever event your component listens for, e.g. from a button:

```blade
<button wire:click="$dispatch('edit-post', { post: {{ $post->id }} })">Edit</button>
```

The open and close events bubble from the component to its own frame, so several modals can live on the same page without naming conventions.

## Customization

- **Width:** pass a class, e.g. `<x-awayn-livewire-modal class="max-w-2xl" ... />`.
- **Styles:** override the `.slm-modal`, `.slm-modal-header`, `.slm-modal-title` and `.slm-modal-close` classes in your own CSS.
- **Translations:** the close button label is translated (`en`, `sv`). Override it in `lang/vendor/simple-livewire-modals/{locale}/modal.php`.

## License

MIT. See [LICENSE](LICENSE).
