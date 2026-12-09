<?php

namespace Drupal\react_paragraphs\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityDeleteForm;
use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Entity\EntityViewBuilder;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\react_paragraphs\ParagraphRowStorageSchema;
use Drupal\react_paragraphs\ParagraphsRowAccessControlHandler;

/**
 * Defines the Paragraphs Row entity.
 *
 * @ingroup react_paragraphs
 */
#[ContentEntityType(
  id: 'paragraph_row',
  label: new TranslatableMarkup('Paragraph Row'),
  entity_keys: [
    'id' => 'id',
    'uuid' => 'uuid',
    'bundle' => 'type',
    'langcode' => 'langcode',
    'revision' => 'revision_id',
    'published' => 'status',
  ],
  handlers: [
    'view_builder' => EntityViewBuilder::class,
    'access' => ParagraphsRowAccessControlHandler::class,
    'storage_schema' => ParagraphRowStorageSchema::class,
    'form' => [
      'default' => ContentEntityForm::class,
      'delete' => ContentEntityDeleteForm::class,
      'edit' => ContentEntityForm::class,
    ],
  ],
  admin_permission: 'administer paragraphs row entities',
  bundle_entity_type: 'paragraphs_row_type',
  bundle_label: new TranslatableMarkup('Row type'),
  base_table: 'paragraph_rows_item',
  data_table: 'paragraph_rows_item_field_data',
  revision_table: 'paragraph_rows_revision',
  revision_data_table: 'paragraph_rows_field_revision',
  translatable: TRUE,
  field_ui_base_route: 'entity.paragraphs_row_type.edit_form',
  additional: [
    'entity_revision_parent_type_field' => 'parent_type',
    'entity_revision_parent_id_field' => 'parent_id',
    'entity_revision_parent_field_name_field' => 'parent_field_name',
    'serialized_field_property_names' => [
      'behavior_settings' => [
        'value',
      ],
    ],
  ],
)]
class ParagraphRow extends Paragraph implements ParagraphsRowInterface {

}
