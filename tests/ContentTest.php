<?php

declare(strict_types = 1);

use JohannSchopplich\Lingohub\Content;
use Kirby\Cms\App;
use Kirby\Data\Json;
use Kirby\Data\Yaml;
use Kirby\Exception\LogicException;
use Kirby\Exception\NotFoundException;
use Kirby\Exception\PermissionException;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Test;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class ContentTest extends ApiRouteTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        self::bootApp([
            'languages' => [
                [
                    'code' => 'en',
                    'name' => 'English',
                    'default' => true
                ],
                [
                    'code' => 'de',
                    'name' => 'Deutsch'
                ]
            ],
            'blueprints' => [
                'users/editor' => [
                    'name' => 'editor',
                    'permissions' => [
                        'pages' => [
                            'update' => false
                        ]
                    ]
                ],
                'users/translator' => [
                    'name' => 'translator',
                    'permissions' => [
                        'pages' => [
                            'changeTitle' => false
                        ]
                    ]
                ],
                'users/outsider' => [
                    'name' => 'outsider',
                    'permissions' => [
                        'site' => [
                            'access' => false
                        ]
                    ]
                ],
                'files/image' => [
                    'fields' => [
                        'alt' => [
                            'type' => 'text'
                        ],
                        'title' => [
                            'type' => 'text'
                        ]
                    ]
                ],
                'pages/default' => [
                    'fields' => [
                        'text' => [
                            'type' => 'textarea',
                            'translate' => true
                        ],
                        'untranslatableText' => [
                            'type' => 'text',
                            'translate' => false
                        ],
                        'meta_title' => [
                            'type' => 'text'
                        ],
                        'blocks' => [
                            'type' => 'blocks',
                            'translate' => true,
                            'fieldsets' => [
                                'text' => [
                                    'tabs' => [
                                        'content' => [
                                            'fields' => [
                                                'text' => [
                                                    'type' => 'textarea',
                                                    'translate' => true
                                                ]
                                            ]
                                        ]
                                    ]
                                ],
                                'heading' => [
                                    'tabs' => [
                                        'content' => [
                                            'fields' => [
                                                'text' => [
                                                    'type' => 'text',
                                                    'translate' => true
                                                ],
                                                'level' => [
                                                    'type' => 'select',
                                                    'translate' => false
                                                ]
                                            ]
                                        ]
                                    ]
                                ],
                                'image_text' => [
                                    'tabs' => [
                                        'content' => [
                                            'fields' => [
                                                'text' => [
                                                    'type' => 'textarea'
                                                ]
                                            ]
                                        ]
                                    ]
                                ],
                                'promo' => [
                                    'translate' => false,
                                    'tabs' => [
                                        'content' => [
                                            'fields' => [
                                                'text' => [
                                                    'type' => 'text'
                                                ]
                                            ]
                                        ]
                                    ]
                                ],
                                'container' => [
                                    'tabs' => [
                                        'content' => [
                                            'fields' => [
                                                'innerblocks' => [
                                                    'type' => 'blocks',
                                                    'translate' => true,
                                                    'fieldsets' => [
                                                        'heading' => [
                                                            'tabs' => [
                                                                'content' => [
                                                                    'fields' => [
                                                                        'text' => [
                                                                            'type' => 'text',
                                                                            'translate' => true
                                                                        ],
                                                                        'level' => [
                                                                            'type' => 'select',
                                                                            'translate' => false
                                                                        ]
                                                                    ]
                                                                ]
                                                            ]
                                                        ],
                                                        'text' => [
                                                            'tabs' => [
                                                                'content' => [
                                                                    'fields' => [
                                                                        'text' => [
                                                                            'type' => 'textarea',
                                                                            'translate' => true
                                                                        ]
                                                                    ]
                                                                ]
                                                            ]
                                                        ],
                                                        'imageblock' => [
                                                            'tabs' => [
                                                                'content' => [
                                                                    'fields' => [
                                                                        'text' => [
                                                                            'type' => 'textarea',
                                                                            'translate' => true
                                                                        ],
                                                                        'image' => [
                                                                            'type' => 'files',
                                                                            'translateInKirbyOnly' => true
                                                                        ]
                                                                    ]
                                                                ]
                                                            ]
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ],
                                'imageblock' => [
                                    'tabs' => [
                                        'content' => [
                                            'fields' => [
                                                'text' => [
                                                    'type' => 'textarea',
                                                    'translate' => true
                                                ],
                                                'image' => [
                                                    'type' => 'files',
                                                    'translateInKirbyOnly' => true
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        'structure' => [
                            'type' => 'structure',
                            'translate' => true,
                            'fields' => [
                                'heading' => [
                                    'type' => 'text',
                                    'translate' => true
                                ],
                                'description' => [
                                    'type' => 'textarea',
                                    'translate' => true
                                ],
                                'note' => [
                                    'type' => 'text',
                                    'translateInKirbyOnly' => true
                                ]
                            ]
                        ],
                        'object' => [
                            'type' => 'object',
                            'translate' => true,
                            'fields' => [
                                'title' => [
                                    'type' => 'text',
                                    'translate' => true
                                ],
                                'description' => [
                                    'type' => 'textarea',
                                    'translate' => true
                                ]
                            ]
                        ],
                        'image' => [
                            'type' => 'files',
                            'translateInKirbyOnly' => true
                        ],
                        'kirbyOnlyText' => [
                            'type' => 'text',
                            'translateInKirbyOnly' => true
                        ],
                        'layoutfield' => [
                            'type' => 'layout',
                            'translate' => true,
                            'fieldsets' => [
                                'imageblock' => [
                                    'tabs' => [
                                        'content' => [
                                            'fields' => [
                                                'text' => [
                                                    'type' => 'textarea',
                                                    'translate' => true
                                                ],
                                                'image' => [
                                                    'type' => 'files',
                                                    'translateInKirbyOnly' => true
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'users' => [
                ['email' => 'admin@example.com', 'role' => 'admin'],
                ['email' => 'editor@example.com', 'role' => 'editor'],
                ['email' => 'translator@example.com', 'role' => 'translator'],
                ['email' => 'outsider@example.com', 'role' => 'outsider']
            ],
            'site' => [
                'children' => [
                    [
                        'slug' => 'test',
                        'template' => 'default',
                        'files' => [
                            [
                                'filename' => 'image.jpg',
                                'template' => 'image',
                                'translations' => [
                                    [
                                        'code' => 'en',
                                        'content' => ['alt' => 'Alt EN', 'title' => 'Title EN']
                                    ],
                                    [
                                        'code' => 'de',
                                        'content' => ['alt' => 'Alt DE', 'title' => 'Titel DE alt']
                                    ]
                                ]
                            ]
                        ],
                        'translations' => [
                            [
                                'code' => 'en',
                                'content' => [
                                    'title' => 'Test Page',
                                    'text' => 'Hello world',
                                    'untranslatableText' => 'Do not translate',
                                    'meta_title' => 'Meta EN',
                                    'blocks' => Json::encode([
                                        [
                                            'type' => 'text',
                                            'id' => 'block1',
                                            'content' => [
                                                'text' => 'Block text content'
                                            ]
                                        ],
                                        [
                                            'type' => 'heading',
                                            'id' => 'block2',
                                            'content' => [
                                                'text' => 'Block heading',
                                                'level' => 'h2'
                                            ]
                                        ],
                                        [
                                            'type' => 'text',
                                            'id' => 'block3',
                                            'isHidden' => true,
                                            'content' => [
                                                'text' => 'Hidden block'
                                            ]
                                        ],
                                        [
                                            'type' => 'container',
                                            'id' => 'container1',
                                            'content' => [
                                                'innerblocks' => Json::encode([
                                                    [
                                                        'type' => 'heading',
                                                        'id' => 'inner1',
                                                        'content' => [
                                                            'text' => 'Inner heading',
                                                            'level' => 'h3'
                                                        ]
                                                    ],
                                                    [
                                                        'type' => 'text',
                                                        'id' => 'inner2',
                                                        'content' => [
                                                            'text' => 'Inner text content'
                                                        ]
                                                    ],
                                                    [
                                                        'type' => 'imageblock',
                                                        'id' => 'innerimg1',
                                                        'content' => [
                                                            'text' => 'Inner image caption',
                                                            'image' => '- file://en-inner-image.jpg'
                                                        ]
                                                    ]
                                                ])
                                            ]
                                        ],
                                        [
                                            'type' => 'imageblock',
                                            'id' => 'imgblock1',
                                            'content' => [
                                                'text' => 'Image caption',
                                                'image' => '- file://en-block-image.jpg'
                                            ]
                                        ],
                                        [
                                            'type' => 'image_text',
                                            'id' => 'imgtext1',
                                            'content' => [
                                                'text' => 'Block EN'
                                            ]
                                        ],
                                        [
                                            'type' => 'promo',
                                            'id' => 'promo1',
                                            'content' => [
                                                'text' => 'Promo EN'
                                            ]
                                        ]
                                    ]),
                                    'structure' => Yaml::encode([
                                        [
                                            'heading' => 'Section 1',
                                            'description' => 'Description 1',
                                            'note' => 'EN Note 1'
                                        ],
                                        [
                                            'heading' => 'Section 2',
                                            'description' => 'Description 2',
                                            'note' => 'EN Note 2'
                                        ]
                                    ]),
                                    'object' => Yaml::encode([
                                        'title' => 'Object title',
                                        'description' => 'Object description'
                                    ]),
                                    'image' => '- file://image-en.jpg',
                                    'kirbyOnlyText' => 'Only translate in Kirby',
                                    'layoutfield' => Json::encode([
                                        [
                                            'id' => 'layout1',
                                            'columns' => [
                                                [
                                                    'blocks' => [
                                                        [
                                                            'type' => 'imageblock',
                                                            'id' => 'layoutimg1',
                                                            'content' => [
                                                                'text' => 'Layout image caption',
                                                                'image' => '- file://en-layout-image.jpg'
                                                            ]
                                                        ]
                                                    ],
                                                    'width' => '1/1'
                                                ]
                                            ]
                                        ]
                                    ])
                                ]
                            ],
                            [
                                'code' => 'de',
                                'content' => [
                                    'title' => 'Testseite',
                                    'text' => 'Hallo Welt',
                                    'meta_title' => 'Meta DE alt',
                                    'image' => '- file://image-de.jpg',
                                    'kirbyOnlyText' => 'Nur in Kirby übersetzen',
                                    'structure' => Yaml::encode([
                                        [
                                            'heading' => 'DE Abschnitt 1',
                                            'description' => 'DE Beschreibung 1',
                                            'note' => 'DE Notiz 1'
                                        ],
                                        [
                                            'heading' => 'DE Abschnitt 2',
                                            'description' => 'DE Beschreibung 2',
                                            'note' => 'DE Notiz 2'
                                        ]
                                    ]),
                                    'blocks' => Json::encode([
                                        [
                                            'type' => 'text',
                                            'id' => 'block1',
                                            'content' => [
                                                'text' => 'DE Block text content'
                                            ]
                                        ],
                                        [
                                            'type' => 'heading',
                                            'id' => 'block2',
                                            'content' => [
                                                'text' => 'DE Block heading',
                                                'level' => 'h2'
                                            ]
                                        ],
                                        [
                                            'type' => 'text',
                                            'id' => 'block3',
                                            'isHidden' => true,
                                            'content' => [
                                                'text' => 'DE Hidden block'
                                            ]
                                        ],
                                        [
                                            'type' => 'container',
                                            'id' => 'container1',
                                            'content' => [
                                                'innerblocks' => Json::encode([
                                                    [
                                                        'type' => 'heading',
                                                        'id' => 'inner1',
                                                        'content' => [
                                                            'text' => 'DE Inner heading',
                                                            'level' => 'h3'
                                                        ]
                                                    ],
                                                    [
                                                        'type' => 'text',
                                                        'id' => 'inner2',
                                                        'content' => [
                                                            'text' => 'DE Inner text content'
                                                        ]
                                                    ],
                                                    [
                                                        'type' => 'imageblock',
                                                        'id' => 'innerimg1',
                                                        'content' => [
                                                            'text' => 'DE Inner image caption',
                                                            'image' => '- file://de-inner-image.jpg'
                                                        ]
                                                    ]
                                                ])
                                            ]
                                        ],
                                        [
                                            'type' => 'imageblock',
                                            'id' => 'imgblock1',
                                            'content' => [
                                                'text' => 'DE Image caption',
                                                'image' => '- file://de-block-image.jpg'
                                            ]
                                        ],
                                        [
                                            'type' => 'image_text',
                                            'id' => 'imgtext1',
                                            'content' => [
                                                'text' => 'Block DE alt'
                                            ]
                                        ]
                                    ]),
                                    'layoutfield' => Json::encode([
                                        [
                                            'id' => 'layout1',
                                            'columns' => [
                                                [
                                                    'blocks' => [
                                                        [
                                                            'type' => 'imageblock',
                                                            'id' => 'layoutimg1',
                                                            'content' => [
                                                                'text' => 'DE Layout image caption',
                                                                'image' => '- file://de-layout-image.jpg'
                                                            ]
                                                        ]
                                                    ],
                                                    'width' => '1/1'
                                                ]
                                            ]
                                        ]
                                    ])
                                ]
                            ]
                        ]
                    ]
                ]
            ],
        ]);
    }

    private static function testPageContent(): Content
    {
        return new Content(App::instance()->page('test'));
    }

    // #region Serialization

    #[Test]
    public function serializes_a_plain_text_field_under_its_own_key(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        $this->assertArrayHasKey('text', $serializedContent);
        $this->assertSame('Hello world', $serializedContent['text']);
    }

    #[Test]
    public function serializes_blocks_under_id_and_type_prefixed_keys(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        $this->assertArrayHasKey('blocks_block1_text_text', $serializedContent);
        $this->assertSame('Block text content', $serializedContent['blocks_block1_text_text']);

        $this->assertArrayHasKey('blocks_block2_heading_text', $serializedContent);
        $this->assertSame('Block heading', $serializedContent['blocks_block2_heading_text']);

        // The `level` select field should be excluded (`translate: false`).
        $this->assertArrayNotHasKey('blocks_block2_heading_level', $serializedContent);
    }

    #[Test]
    public function serializes_field_names_and_block_types_that_contain_underscores(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        $this->assertSame('Meta EN', $serializedContent['meta_title']);
        $this->assertSame('Block EN', $serializedContent['blocks_imgtext1_image_text_text']);
    }

    #[Test]
    public function serializes_the_title_field_of_a_file_blueprint(): void
    {
        $content = new Content(App::instance()->file('test/image.jpg'));

        $this->assertSame('Title EN', $content->serializeContent('en')['title'] ?? null);
    }

    #[Test]
    public function serializes_the_title_in_the_requested_language(): void
    {
        $content = self::testPageContent();

        $this->assertSame('Test Page', $content->serializeContent('en')['title']);
        $this->assertSame('Testseite', $content->serializeContent('de')['title']);
    }

    #[Test]
    public function omits_a_field_marked_translate_false_from_the_export(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        $this->assertArrayNotHasKey('untranslatableText', $serializedContent);
    }

    #[Test]
    public function omits_hidden_blocks_from_the_export(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        $this->assertArrayNotHasKey('blocks_block3_text_text', $serializedContent);
    }

    #[Test]
    public function omits_blocks_of_a_fieldset_marked_translate_false_from_the_export(): void
    {
        $content = self::testPageContent();

        $this->assertArrayNotHasKey('blocks_promo1_promo_text', $content->serializeContent('en'));
    }

    #[Test]
    public function serializes_structure_rows_under_indexed_keys(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        $this->assertArrayHasKey('structure_0_heading', $serializedContent);
        $this->assertSame('Section 1', $serializedContent['structure_0_heading']);

        $this->assertArrayHasKey('structure_1_description', $serializedContent);
        $this->assertSame('Description 2', $serializedContent['structure_1_description']);
    }

    #[Test]
    public function serializes_object_properties_under_prefixed_keys(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        $this->assertArrayHasKey('object_title', $serializedContent);
        $this->assertSame('Object title', $serializedContent['object_title']);

        $this->assertArrayHasKey('object_description', $serializedContent);
        $this->assertSame('Object description', $serializedContent['object_description']);
    }

    #[Test]
    public function serializes_nested_blocks_under_deep_container_keys(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        // Nested blocks should produce deep keys:
        // blocks_{containerId}_{containerType}_{innerFieldName}_{innerBlockId}_{innerBlockType}_{contentField}
        $this->assertArrayHasKey('blocks_container1_container_innerblocks_inner1_heading_text', $serializedContent);
        $this->assertSame('Inner heading', $serializedContent['blocks_container1_container_innerblocks_inner1_heading_text']);

        $this->assertArrayHasKey('blocks_container1_container_innerblocks_inner2_text_text', $serializedContent);
        $this->assertSame('Inner text content', $serializedContent['blocks_container1_container_innerblocks_inner2_text_text']);

        // The `level` field of the nested heading should be excluded.
        $this->assertArrayNotHasKey('blocks_container1_container_innerblocks_inner1_heading_level', $serializedContent);
    }

    #[Test]
    public function omits_translateInKirbyOnly_fields_from_the_export(): void
    {
        $content = self::testPageContent();
        $serializedContent = $content->serializeContent('en');

        // A top-level files field with `translateInKirbyOnly` is already excluded by
        // `isTextLikeField()`, but a text field with `translateInKirbyOnly` has to be too.
        $this->assertArrayNotHasKey('kirbyOnlyText', $serializedContent);

        // The `image` field (files type) should also not appear.
        $this->assertArrayNotHasKey('image', $serializedContent);
    }

    // #endregion

    // #region Deserialization

    #[Test]
    public function deserializes_a_plain_text_field_under_its_own_key(): void
    {
        $content = self::testPageContent();
        $deserializedContent = $content->deserializeContent([
            'text' => 'Hallo Welt'
        ], 'de');

        $this->assertSame('Hallo Welt', $deserializedContent['text']);
    }

    #[Test]
    public function deserializes_the_title_field_of_a_file_blueprint(): void
    {
        $content = new Content(App::instance()->file('test/image.jpg'));

        $this->assertSame('Titel DE', $content->deserializeContent(['title' => 'Titel DE'], 'de')['title']);
    }

    #[Test]
    public function deserializes_blocks_under_id_and_type_prefixed_keys(): void
    {
        $content = self::testPageContent();
        $deserializedContent = $content->deserializeContent([
            'blocks_block1_text_text' => 'Blocktext Inhalt',
            'blocks_block2_heading_text' => 'Block Überschrift'
        ], 'de');

        $blocks = Json::decode($deserializedContent['blocks']);

        // Block IDs and types must be preserved.
        $this->assertSame('block1', $blocks[0]['id']);
        $this->assertSame('text', $blocks[0]['type']);
        $this->assertSame('Blocktext Inhalt', $blocks[0]['content']['text']);

        $this->assertSame('block2', $blocks[1]['id']);
        $this->assertSame('heading', $blocks[1]['type']);
        $this->assertSame('Block Überschrift', $blocks[1]['content']['text']);
        // Non-translated fields should be preserved from the default language.
        $this->assertSame('h2', $blocks[1]['content']['level']);
    }

    #[Test]
    public function deserializes_field_names_and_block_types_that_contain_underscores(): void
    {
        $content = self::testPageContent();
        $deserializedContent = $content->deserializeContent([
            'meta_title' => 'Meta DE',
            'blocks_imgtext1_image_text_text' => 'Block DE'
        ], 'de');

        $this->assertSame('Meta DE', $deserializedContent['meta_title']);

        $blocks = Json::decode($deserializedContent['blocks']);
        $this->assertSame('Block DE', $blocks[5]['content']['text']);
    }

    #[Test]
    public function deserializes_structure_rows_under_indexed_keys(): void
    {
        $content = self::testPageContent();
        $deserializedContent = $content->deserializeContent([
            'structure_0_heading' => 'Abschnitt 1',
            'structure_0_description' => 'Beschreibung 1',
            'structure_1_heading' => 'Abschnitt 2',
            'structure_1_description' => 'Beschreibung 2'
        ], 'de');

        $structure = Yaml::decode($deserializedContent['structure']);
        $this->assertSame('Abschnitt 1', $structure[0]['heading']);
        $this->assertSame('Beschreibung 1', $structure[0]['description']);
        $this->assertSame('Abschnitt 2', $structure[1]['heading']);
        $this->assertSame('Beschreibung 2', $structure[1]['description']);
    }

    #[Test]
    public function deserializes_object_properties_under_prefixed_keys(): void
    {
        $content = self::testPageContent();
        $deserializedContent = $content->deserializeContent([
            'object_title' => 'Objekt Titel',
            'object_description' => 'Objekt Beschreibung'
        ], 'de');

        $object = Yaml::decode($deserializedContent['object']);
        $this->assertSame('Objekt Titel', $object['title']);
        $this->assertSame('Objekt Beschreibung', $object['description']);
    }

    #[Test]
    public function deserializes_nested_blocks_under_deep_container_keys(): void
    {
        $content = self::testPageContent();
        $deserializedContent = $content->deserializeContent([
            'blocks_container1_container_innerblocks_inner1_heading_text' => 'Innere Überschrift',
            'blocks_container1_container_innerblocks_inner2_text_text' => 'Innerer Text'
        ], 'de');

        $blocks = Json::decode($deserializedContent['blocks']);

        $containerBlock = null;
        foreach ($blocks as $block) {
            if ($block['id'] === 'container1') {
                $containerBlock = $block;
                break;
            }
        }

        $this->assertNotNull($containerBlock, 'Container block must exist');
        $this->assertSame('container', $containerBlock['type']);

        $innerBlocks = Json::decode($containerBlock['content']['innerblocks']);

        $this->assertCount(3, $innerBlocks);

        $this->assertSame('inner1', $innerBlocks[0]['id']);
        $this->assertSame('heading', $innerBlocks[0]['type']);
        $this->assertSame('Innere Überschrift', $innerBlocks[0]['content']['text']);
        $this->assertSame('h3', $innerBlocks[0]['content']['level']);

        $this->assertSame('inner2', $innerBlocks[1]['id']);
        $this->assertSame('text', $innerBlocks[1]['type']);
        $this->assertSame('Innerer Text', $innerBlocks[1]['content']['text']);
    }

    #[Test]
    public function nested_blocks_round_trip_through_the_export_format(): void
    {
        $content = self::testPageContent();

        $serializedContent = $content->serializeContent('en');

        $this->assertArrayHasKey('blocks_container1_container_innerblocks_inner1_heading_text', $serializedContent);
        $this->assertArrayHasKey('blocks_container1_container_innerblocks_inner2_text_text', $serializedContent);

        // Simulate translation by prefixing values.
        $translatedContent = [];
        foreach ($serializedContent as $key => $value) {
            $translatedContent[$key] = '[de]' . $value;
        }

        $deserializedContent = $content->deserializeContent($translatedContent, 'de');
        $blocks = Json::decode($deserializedContent['blocks']);

        $containerBlock = null;
        foreach ($blocks as $block) {
            if ($block['id'] === 'container1') {
                $containerBlock = $block;
                break;
            }
        }

        $this->assertNotNull($containerBlock);
        $innerBlocks = Json::decode($containerBlock['content']['innerblocks']);

        $this->assertSame('[de]Inner heading', $innerBlocks[0]['content']['text']);
        $this->assertSame('heading', $innerBlocks[0]['type']);
        $this->assertSame('h3', $innerBlocks[0]['content']['level']);

        $this->assertSame('[de]Inner text content', $innerBlocks[1]['content']['text']);
        $this->assertSame('text', $innerBlocks[1]['type']);
    }

    #[Test]
    public function keeps_the_target_translation_of_segments_missing_from_the_download(): void
    {
        $content = self::testPageContent();

        $deserializedContent = $content->deserializeContent([], 'de');

        $this->assertSame('Testseite', $deserializedContent['title']);
        $this->assertSame('Hallo Welt', $deserializedContent['text']);
    }

    #[Test]
    public function keeps_the_target_translation_of_segments_empty_in_the_download(): void
    {
        $content = self::testPageContent();

        $deserializedContent = $content->deserializeContent([
            'text' => ''
        ], 'de');

        $this->assertSame('Hallo Welt', $deserializedContent['text']);
    }

    #[Test]
    public function falls_back_to_the_default_language_for_segments_the_target_lacks(): void
    {
        $content = self::testPageContent();

        $deserializedContent = $content->deserializeContent([], 'de');

        // The German fixture has no `object` field.
        $this->assertSame('Object title', Yaml::decode($deserializedContent['object'])['title']);
    }

    // #endregion

    // #region translateInKirbyOnly

    #[Test]
    public function restores_a_top_level_translateInKirbyOnly_field_from_the_target_language(): void
    {
        $content = self::testPageContent();

        $deserializedContent = $content->deserializeContent([
            'text' => 'Hallo Welt'
        ], 'de');

        $this->assertSame('- file://image-de.jpg', $deserializedContent['image']);
    }

    #[Test]
    public function restores_translateInKirbyOnly_fields_inside_blocks(): void
    {
        $content = self::testPageContent();

        // Translate the text field of the `imageblock`, but the `image` field
        // should be restored from DE (`translateInKirbyOnly`: true).
        $deserializedContent = $content->deserializeContent([
            'blocks_imgblock1_imageblock_text' => 'DE Bildunterschrift'
        ], 'de');

        $blocks = Json::decode($deserializedContent['blocks']);

        $imageBlock = null;
        foreach ($blocks as $block) {
            if ($block['id'] === 'imgblock1') {
                $imageBlock = $block;
                break;
            }
        }

        $this->assertNotNull($imageBlock, 'Image block must exist');
        $this->assertSame('imageblock', $imageBlock['type']);

        $this->assertSame('DE Bildunterschrift', $imageBlock['content']['text']);

        // Image should be restored from DE, not the EN default.
        $this->assertSame('- file://de-block-image.jpg', $imageBlock['content']['image']);
    }

    #[Test]
    public function restores_translateInKirbyOnly_fields_inside_nested_blocks(): void
    {
        $content = self::testPageContent();

        // Translate the nested `imageblock`'s text, but the `image` field should be restored from DE.
        $deserializedContent = $content->deserializeContent([
            'blocks_container1_container_innerblocks_innerimg1_imageblock_text' => 'DE Innere Bildunterschrift'
        ], 'de');

        $blocks = Json::decode($deserializedContent['blocks']);

        $containerBlock = null;
        foreach ($blocks as $block) {
            if ($block['id'] === 'container1') {
                $containerBlock = $block;
                break;
            }
        }

        $this->assertNotNull($containerBlock, 'Container block must exist');
        $innerBlocks = Json::decode($containerBlock['content']['innerblocks']);

        $innerImageBlock = null;
        foreach ($innerBlocks as $block) {
            if ($block['id'] === 'innerimg1') {
                $innerImageBlock = $block;
                break;
            }
        }

        $this->assertNotNull($innerImageBlock, 'Inner image block must exist');
        $this->assertSame('imageblock', $innerImageBlock['type']);

        $this->assertSame('DE Innere Bildunterschrift', $innerImageBlock['content']['text']);

        // Image should be restored from DE, not the EN default.
        $this->assertSame('- file://de-inner-image.jpg', $innerImageBlock['content']['image']);
    }

    #[Test]
    public function restores_translateInKirbyOnly_fields_inside_layout_blocks(): void
    {
        $content = self::testPageContent();

        // Translate the layout `imageblock`'s text, but the `image` field should be restored from DE.
        $deserializedContent = $content->deserializeContent([
            'layoutfield_layoutimg1_imageblock_text' => 'DE Layout Bildunterschrift'
        ], 'de');

        $layouts = Json::decode($deserializedContent['layoutfield']);

        $this->assertNotEmpty($layouts);
        $this->assertSame('layout1', $layouts[0]['id']);

        $layoutBlocks = $layouts[0]['columns'][0]['blocks'];
        $this->assertNotEmpty($layoutBlocks);

        $imageBlock = $layoutBlocks[0];
        $this->assertSame('layoutimg1', $imageBlock['id']);
        $this->assertSame('imageblock', $imageBlock['type']);

        $this->assertSame('DE Layout Bildunterschrift', $imageBlock['content']['text']);

        // Image should be restored from DE, not the EN default.
        $this->assertSame('- file://de-layout-image.jpg', $imageBlock['content']['image']);
    }

    #[Test]
    public function restores_a_top_level_translateInKirbyOnly_field_alongside_block_translations(): void
    {
        $content = self::testPageContent();

        $deserializedContent = $content->deserializeContent([
            'text' => 'Neuer Text',
            'blocks_imgblock1_imageblock_text' => 'Bildunterschrift'
        ], 'de');

        $this->assertSame('- file://image-de.jpg', $deserializedContent['image']);

        $this->assertSame('Neuer Text', $deserializedContent['text']);
    }

    #[Test]
    public function restores_translateInKirbyOnly_fields_inside_structure_rows(): void
    {
        $content = self::testPageContent();

        // Translate structure fields, but `note` (`translateInKirbyOnly`) should be preserved from DE.
        $deserializedContent = $content->deserializeContent([
            'structure_0_heading' => 'Neuer Abschnitt 1',
            'structure_0_description' => 'Neue Beschreibung 1'
        ], 'de');

        $structure = Yaml::decode($deserializedContent['structure']);

        $this->assertSame('Neuer Abschnitt 1', $structure[0]['heading']);
        $this->assertSame('Neue Beschreibung 1', $structure[0]['description']);

        // The `translateInKirbyOnly` field should be restored from DE.
        $this->assertSame('DE Notiz 1', $structure[0]['note']);
        $this->assertSame('DE Notiz 2', $structure[1]['note']);
    }

    // #endregion

    // #region Upload permission

    #[Test]
    public function uploadTranslation_throws_for_a_user_who_may_not_update_the_page_before_calling_lingohub(): void
    {
        App::instance()->clone([
            'options' => [
                'johannschopplich.lingohub' => [
                    'apiKey' => 'test-key',
                    'workspaceId' => 'test-workspace',
                    'projectId' => 'test-project'
                ],
                'remote' => ['test' => true]
            ]
        ])->impersonate('editor@example.com');

        $this->expectException(PermissionException::class);

        self::testPageContent()->uploadTranslation('en');
    }

    // #endregion

    // #region Download permission

    #[Test]
    public function writeTranslation_throws_for_a_user_who_may_not_update_the_page(): void
    {
        App::instance()->impersonate('editor@example.com');

        $this->expectException(PermissionException::class);

        self::testPageContent()->writeTranslation(['text' => 'Neuer Text'], 'de');
    }

    #[Test]
    public function downloadTranslation_throws_for_a_user_who_may_not_update_the_page_before_calling_lingohub(): void
    {
        App::instance()->clone([
            'options' => [
                'johannschopplich.lingohub' => [
                    'apiKey' => 'test-key',
                    'workspaceId' => 'test-workspace',
                    'projectId' => 'test-project'
                ],
                // A request that slips through fails without reaching the network.
                'remote' => ['test' => true]
            ]
        ])->impersonate('editor@example.com');

        $this->expectException(PermissionException::class);

        self::testPageContent()->downloadTranslation('de');
    }

    #[Test]
    public function downloadTranslation_reaches_lingohub_for_a_user_who_may_update_the_page(): void
    {
        App::instance()->clone([
            'options' => [
                'johannschopplich.lingohub' => [
                    'apiKey' => 'test-key',
                    'workspaceId' => 'test-workspace',
                    'projectId' => 'test-project'
                ],
                'remote' => ['test' => true]
            ]
        ])->impersonate('admin@example.com');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Lingohub API request failed');

        self::testPageContent()->downloadTranslation('de');
    }

    #[Test]
    public function writeTranslation_throws_on_a_title_change_by_a_user_who_may_not_change_the_title(): void
    {
        App::instance()->impersonate('translator@example.com');

        try {
            self::testPageContent()->writeTranslation(['title' => 'Neuer Titel', 'text' => 'Neuer Text'], 'de');
            $this->fail('Expected a PermissionException');
        } catch (PermissionException) {
            $this->assertSame('Hallo Welt', page('test')->content('de')->get('text')->value());
        }
    }

    #[Test]
    public function writeTranslation_skips_an_unchanged_title_for_a_user_who_may_not_change_the_title(): void
    {
        App::instance()->impersonate('translator@example.com');

        self::testPageContent()->writeTranslation(['title' => 'Testseite', 'text' => 'Neuer Text'], 'de');

        $this->assertSame('Neuer Text', page('test')->content('de')->get('text')->value());
    }

    #[Test]
    public function writeTranslation_changes_the_title_for_a_user_who_may_change_it(): void
    {
        App::instance()->impersonate('admin@example.com');

        self::testPageContent()->writeTranslation(['title' => 'Neuer Titel'], 'de');

        $this->assertSame('Neuer Titel', page('test')->content('de')->get('title')->value());
    }

    // #endregion

    // #region Access

    #[Test]
    public function fromPath_throws_for_a_user_who_may_not_access_the_site(): void
    {
        App::instance()->impersonate('outsider@example.com');

        $this->expectException(NotFoundException::class);

        Content::fromPath('site');
    }

    // #endregion
}
