(function (wp, data) {
	'use strict';
	const el = wp.element.createElement;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, SelectControl, RangeControl, ToggleControl, TextControl } = wp.components;
	const Preview = wp.serverSideRender.ServerSideRender || wp.serverSideRender.default || wp.serverSideRender;
	function TermPicker({ taxonomy, ids, onChange }) {
		const { useState, useEffect } = wp.element;
		const [search, setSearch] = useState('');
		const [terms, setTerms] = useState([]);
		const [status, setStatus] = useState('loading');
		const selected = [...new Set(ids.split(/[\s,]+/).filter(id => /^\d+$/.test(id) && Number(id)))];
		const selection = selected.join(',');

		useEffect(() => {
			let active = true;
			setStatus('loading');
			const timer = setTimeout(() => {
				const params = new URLSearchParams({ taxonomy, search, include: selection });
				wp.apiFetch({ path: data.path + '?' + params }).then(results => {
					if (!active) return;
					setTerms(results);
					setStatus('');
				}).catch(() => {
					if (active) setStatus('error');
				});
			}, 250);
			return () => { active = false; clearTimeout(timer); };
		}, [taxonomy, search, selection]);

		const labels = new Map(terms.map(term => [term.value, term.label]));
		const choices = terms.filter(term => !selected.includes(term.value));
		return el('div', { style: { marginBottom: '20px' } },
			el(TextControl, { label: data.search, value: search, onChange: setSearch, help: data.help }),
			el('div', { style: { maxHeight: '250px', overflowY: 'auto', padding: '4px' } },
				...selected.map(id => el(wp.components.CheckboxControl, {
					key: id, label: labels.get(id) || '#' + id, checked: true,
					onChange: () => onChange(selected.filter(value => value !== id).join(','))
				})),
				status === 'loading' && el(wp.components.Spinner),
				status === 'error' && el('p', { role: 'alert' }, data.error),
				!status && !choices.length && el('p', null, data.none),
				!status && choices.map(term => el(wp.components.CheckboxControl, {
					key: term.value, label: term.label, checked: false,
					onChange: () => onChange([...selected, term.value].join(','))
				}))
			),
			ids && el(wp.components.Button, { variant: 'link', onClick: () => onChange('') }, data.clear)
		);
	}

	wp.blocks.registerBlockType(data.name, {
		apiVersion: data.apiVersion,
		title: data.title,
		icon: 'grid-view',
		category: 'widgets',
		attributes: data.attributes,
		supports: { html: false },
		edit({ attributes, setAttributes }) {
			const ranges = Object.keys(data.controls).map(key => el(RangeControl, {
				key, label: data.labels[key], value: attributes[key],
				min: data.controls[key][1], max: data.controls[key][2],
				onChange: value => setAttributes({ [key]: value })
			}));
			const options = Object.entries(data.taxonomies).map(([value, label]) => ({ value, label }));
			if (!data.taxonomies[attributes.taxonomy]) options.unshift({ value: attributes.taxonomy, label: '—' });
			return el('div', useBlockProps(),
				el(InspectorControls, null, el(PanelBody, { title: data.title },
					el(SelectControl, {
						label: data.label, options, value: attributes.taxonomy,
						onChange: taxonomy => setAttributes({ taxonomy, ids: '' })
					}),
					data.taxonomies[attributes.taxonomy] && el(TermPicker, {
						key: attributes.taxonomy, taxonomy: attributes.taxonomy, ids: attributes.ids || '',
						onChange: ids => setAttributes({ ids })
					}),
					el(ToggleControl, {
						label: data.imagesOnly, checked: attributes.images_only,
						onChange: images_only => setAttributes({ images_only })
					}),
					el(ToggleControl, {
						label: data.link, checked: attributes.link,
						onChange: link => setAttributes({ link })
					})
				), el(PanelBody, { title: data.layout }, ...ranges)),
				el('div', { inert: 'inert' }, el(Preview, {
					block: data.name, attributes,
					EmptyResponsePlaceholder: () => el('p', null, data.empty)
				}))
			);
		},
		save: () => null
	});
})(window.wp, window.termSnapBlock);
