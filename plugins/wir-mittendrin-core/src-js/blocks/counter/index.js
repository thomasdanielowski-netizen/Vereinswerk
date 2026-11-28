/**
 * Block „Kennzahl“ (A10.26, A13.17, A27.06; ADR-031).
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import save from './save';
import './style.scss';

registerBlockType( metadata.name, { edit: Edit, save } );
