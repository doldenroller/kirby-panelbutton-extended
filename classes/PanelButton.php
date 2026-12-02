<?php

namespace Doldenroller\PanelButton;

use Kirby\Form\Field\DisplayField;
use Kirby\Reflection\Attributes\Prop;

class PanelButtonField extends DisplayField
{
  /**
   * Text shown when no page links here
   */
  #[Prop]
  protected array|string|null $text = null;

  #[Prop]
  protected string $theme = 'positve';

  #[Prop]
  protected string $icon = 'icon';

  #[Prop]
  protected string $url = 'url';

  #[Prop]
  protected string $size = 'lg';

  #[Prop]
  protected string|null $redirect = null;

  #[Prop]
  protected bool $disabled = false;

  #[Prop]
  protected bool $fullwidth = false;

  #[Prop]
  protected bool $open = false;

  #[Prop]
  protected bool $reload = false;

  #[Prop]
  protected bool $dialog = false;

  #[Prop]
  protected bool $isLoading = false;

  #[Prop]
  protected bool $hasError = false;

  #[Prop]
  protected array|string|null $dialogtext = null;

  public function text(): string
  {
    return $this->stringTemplateI18n($this->text) ?? 'Click here';
  }

  public function dialogtext(): string|null
  {
    return $this->stringTemplateI18n($this->dialogtext);
  }

  public function url(): string
  {
    return $this->model()->toSafeString($this->url);
  }

}
