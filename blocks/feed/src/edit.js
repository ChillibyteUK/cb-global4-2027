import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import { Button, FormTokenField, RangeControl, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import SectionFields from '../../_shared/SectionFields';
import PostTypePicker from '../../_shared/PostTypePicker';
import SiteUrlInput from '../../_shared/SiteUrlInput';

const SOURCES = [
	{ value: 'posts', label: __( 'Latest news posts', 'cb-global4-2027' ) },
	{ value: 'related_posts', label: __( 'Related posts (excludes the current post)', 'cb-global4-2027' ) },
	{ value: 'post_index', label: __( 'News index (category and year filters, search)', 'cb-global4-2027' ) },
	{ value: 'case_studies', label: __( 'All case studies', 'cb-global4-2027' ) },
	{ value: 'selected_case_studies', label: __( 'Selected case studies', 'cb-global4-2027' ) },
	{ value: 'webinars', label: __( 'Webinars (on demand)', 'cb-global4-2027' ) },
];

const MAX_SELECTED = 6;

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { source, count, categories = [], selectedIds = [], showFilter, showViewAll, viewAllLabel, viewAllUrl } = attributes;
	const blockProps = useBlockProps( { className: 'cb-global4-2027-editor-block' } );

	const terms = useSelect( ( select ) => select( coreStore ).getEntityRecords( 'taxonomy', 'category', { per_page: -1 } ), [] );
	const termList = terms || [];
	const nameById = ( id ) => {
		const t = termList.find( ( x ) => x.id === id );
		return t ? decodeEntities( t.name ) : '';
	};
	const idByName = ( name ) => {
		const t = termList.find( ( x ) => decodeEntities( x.name ) === name );
		return t ? t.id : 0;
	};

	const usesCategories = 'posts' === source || 'related_posts' === source;
	const usesCount = 'posts' === source || 'related_posts' === source;
	const hasViewAll = 'post_index' !== source;

	function setSelected( index, id ) {
		const next = selectedIds.slice();
		if ( id ) {
			next[ index ] = id;
		} else {
			next.splice( index, 1 );
		}
		setAttributes( { selectedIds: next } );
	}

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ __( 'CB Feed', 'cb-global4-2027' ) } storageNamespace="feed">
			<SectionFields attributes={ attributes } setAttributes={ setAttributes } />
			<SelectControl
				label={ __( 'Content to show', 'cb-global4-2027' ) }
				value={ source }
				options={ SOURCES }
				onChange={ ( value ) => setAttributes( { source: value } ) }
			/>

			{ usesCount && (
				<RangeControl label={ __( 'Number of posts', 'cb-global4-2027' ) } value={ count || 3 } min={ 1 } max={ 12 } onChange={ ( value ) => setAttributes( { count: value } ) } />
			) }

			{ usesCategories && (
				<FormTokenField
					label={ __( 'Only these categories (leave empty for all)', 'cb-global4-2027' ) }
					value={ categories.map( nameById ).filter( Boolean ) }
					suggestions={ termList.map( ( t ) => decodeEntities( t.name ) ) }
					onChange={ ( tokens ) => setAttributes( { categories: tokens.map( idByName ).filter( Boolean ) } ) }
					__experimentalExpandOnFocus
				/>
			) }

			{ 'selected_case_studies' === source && (
				<div className="cb-global4-2027-feed-selected">
					<p><strong>{ __( 'Case studies (in this order)', 'cb-global4-2027' ) }</strong></p>
					{ selectedIds.map( ( id, index ) => (
						<PostTypePicker key={ `${ index }-${ id }` } label={ `${ __( 'Case study', 'cb-global4-2027' ) } ${ index + 1 }` } postType="case_study" value={ id } onChange={ ( value ) => setSelected( index, value ) } />
					) ) }
					{ selectedIds.length < MAX_SELECTED && (
						<PostTypePicker
							key={ `new-${ selectedIds.length }` }
							label={ __( 'Add a case study', 'cb-global4-2027' ) }
							postType="case_study"
							value={ 0 }
							onChange={ ( value ) => value && setAttributes( { selectedIds: [ ...selectedIds, value ] } ) }
						/>
					) }
					{ selectedIds.length > 0 && (
						<Button variant="link" isDestructive onClick={ () => setAttributes( { selectedIds: [] } ) }>
							{ __( 'Clear all', 'cb-global4-2027' ) }
						</Button>
					) }
				</div>
			) }

			{ 'case_studies' === source && (
				<ToggleControl label={ __( 'Show industry filter dropdown', 'cb-global4-2027' ) } checked={ !! showFilter } onChange={ ( value ) => setAttributes( { showFilter: value } ) } />
			) }

			{ hasViewAll && (
				<>
					<ToggleControl label={ __( 'Show a "view all" link', 'cb-global4-2027' ) } checked={ !! showViewAll } onChange={ ( value ) => setAttributes( { showViewAll: value } ) } />
					{ showViewAll && (
						<>
							<TextControl label={ __( 'Link label', 'cb-global4-2027' ) } value={ viewAllLabel || '' } onChange={ ( value ) => setAttributes( { viewAllLabel: value } ) } />
							<p style={ { marginBottom: 4 } }><strong>{ __( 'Link URL', 'cb-global4-2027' ) }</strong></p>
							<SiteUrlInput value={ viewAllUrl || '' } onChange={ ( value ) => setAttributes( { viewAllUrl: value } ) } />
						</>
					) }
				</>
			) }
		</EditorBlockShell>
	);
}
