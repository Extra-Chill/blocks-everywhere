/**
 * Internal dependencies
 */
import { resolveMountSettings } from './settings';

jest.mock( '@wordpress/rich-text', () => ( {
	store: 'core/rich-text',
} ) );

jest.mock( '@wordpress/data', () => ( {
	select: () => ( {
		getFormatTypes: () => [ { name: 'core/bold' }, { name: 'core/code' } ],
	} ),
} ) );

jest.mock( './services', () => ( {
	resolveEditorServices: () => ( {} ),
} ) );

function createSettings( overrides = {} ) {
	return {
		container: '.editor',
		editor: {},
		blocksEverywhere: {
			blocks: { allowBlocks: [ 'core/paragraph' ] },
		},
		...overrides,
	};
}

describe( 'resolveMountSettings', () => {
	it( 'keeps conflicting consumer restrictions isolated', () => {
		const first = resolveMountSettings(
			createSettings( {
				allowUrlEmbed: false,
				pastePlainText: true,
				replaceParagraphCode: true,
			} )
		);
		const second = resolveMountSettings(
			createSettings( {
				allowUrlEmbed: true,
				blocksEverywhere: {
					blocks: { allowBlocks: [ 'core/paragraph', 'core/heading' ] },
				},
			} )
		);

		expect( first.editor.allowedBlockTypes ).toEqual( [ 'core/paragraph' ] );
		expect( first.editor.blocksEverywhere ).toEqual( {
			allowHeading: false,
			allowUrlEmbed: false,
			allowedFormats: [ 'core/bold' ],
			pastePlainText: true,
			replaceParagraphCode: true,
		} );
		expect( second.editor.allowedBlockTypes ).toEqual( [ 'core/paragraph', 'core/heading' ] );
		expect( second.editor.blocksEverywhere ).toEqual( {
			allowHeading: true,
			allowUrlEmbed: true,
			allowedFormats: [ 'core/bold' ],
			pastePlainText: false,
			replaceParagraphCode: false,
		} );
		expect( first.editor.__experimentalFeatures.blocksEverywhere.allowedFormats ).toEqual( [ 'core/bold' ] );
		expect( second.editor.__experimentalFeatures.blocksEverywhere.allowHeading ).toBe( true );
		expect( second.editor.__experimentalFeatures.blocksEverywhere ).toEqual( second.editor.blocksEverywhere );
	} );

	it( 'merges into existing experimental features', () => {
		const settings = resolveMountSettings(
			createSettings( {
				editor: {
					__experimentalFeatures: {
						typography: { dropCap: false },
						blocksEverywhere: { customKey: 'kept' },
					},
				},
			} )
		);

		expect( settings.editor.__experimentalFeatures.typography ).toEqual( { dropCap: false } );
		expect( settings.editor.__experimentalFeatures.blocksEverywhere ).toEqual( {
			customKey: 'kept',
			allowHeading: false,
			allowUrlEmbed: true,
			allowedFormats: [ 'core/bold' ],
			pastePlainText: false,
			replaceParagraphCode: false,
		} );
	} );
} );
