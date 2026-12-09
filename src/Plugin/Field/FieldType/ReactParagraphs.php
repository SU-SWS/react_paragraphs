<?php

namespace Drupal\react_paragraphs\Plugin\Field\FieldType;

use Drupal\Core\Field\Attribute\FieldType;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\TypedData\DataDefinition;
use Drupal\entity_reference_revisions\EntityReferenceRevisionsFieldItemList;
use Drupal\entity_reference_revisions\Plugin\Field\FieldType\EntityReferenceRevisionsItem;

/**
 * Plugin implementation of the 'react_paragraphs' field type.
 *
 * This plugin is deprecated and is only used for upgrade process. It will be
 * Marked as deprecated and removed in a later release.
 *
 * @codeCoverageIgnore This will be removed in the next major release.
 */
#[FieldType(
  id: 'react_paragraphs',
  label: new TranslatableMarkup('React Paragraphs'),
  description: new TranslatableMarkup('My Field Type'),
  category: 'reference',
  default_widget: 'react_paragraphs',
  default_formatter: 'react_paragraphs',
  no_ui: TRUE,
  list_class: EntityReferenceRevisionsFieldItemList::class,
  cardinality: -1,
)]
class ReactParagraphs extends EntityReferenceRevisionsItem {

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition) {
    $properties = parent::propertyDefinitions($field_definition);
    $properties['settings'] = DataDefinition::create('string')
      ->setLabel(t('Settings'));
    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public static function schema(FieldStorageDefinitionInterface $field_definition) {
    $schema = parent::schema($field_definition);
    $schema['columns']['settings'] = [
      'description' => 'Settings for the item.',
      'type' => 'blob',
      'size' => 'normal',
    ];
    return $schema;
  }

}
