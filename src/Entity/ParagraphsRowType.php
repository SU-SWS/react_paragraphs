<?php

namespace Drupal\react_paragraphs\Entity;

use Drupal\Core\Entity\Attribute\ConfigEntityType;
use Drupal\Core\Entity\EntityViewBuilder;
use Drupal\Core\Entity\Routing\AdminHtmlRouteProvider;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\paragraphs\Entity\ParagraphsType;
use Drupal\react_paragraphs\Form\ParagraphsRowTypeDeleteForm;
use Drupal\react_paragraphs\Form\ParagraphsRowTypeForm;
use Drupal\react_paragraphs\ParagraphsRowTypeListBuilder;

/**
 * Defines the Paragraphs Row type entity.
 */
#[ConfigEntityType(
  id: 'paragraphs_row_type',
  label: new TranslatableMarkup('Row type'),
  config_prefix: 'paragraphs_row_type',
  entity_keys: [
    'id' => 'id',
    'label' => 'label',
    'uuid' => 'uuid',
  ],
  handlers: [
    'view_builder' => EntityViewBuilder::class,
    'list_builder' => ParagraphsRowTypeListBuilder::class,
    'form' => [
      'add' => ParagraphsRowTypeForm::class,
      'edit' => ParagraphsRowTypeForm::class,
      'delete' => ParagraphsRowTypeDeleteForm::class,
    ],
    'route_provider' => [
      'html' => AdminHtmlRouteProvider::class,
    ],
  ],
  links: [
    'add-form' => '/admin/structure/paragraphs_row_type/add',
    'edit-form' => '/admin/structure/paragraphs_row_type/{paragraphs_row_type}/edit',
    'delete-form' => '/admin/structure/paragraphs_row_type/{paragraphs_row_type}/delete',
    'collection' => '/admin/structure/paragraphs_row_type',
  ],
  admin_permission: 'administer paragraphs row types',
  bundle_of: 'paragraph_row',
  config_export: [
    'id',
    'label',
    'description',
    'behavior_plugins',
  ],
)]
class ParagraphsRowType extends ParagraphsType implements ParagraphsRowTypeInterface {

}
