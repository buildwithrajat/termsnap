(function (wp, data) {
	'use strict';
	const { createElement: el, useEffect, useState } = wp.element;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, SelectControl, ComboboxControl, ToggleControl, Placeholder, Spinner } = wp.components;
	const Preview = wp.serverSideRender.ServerSideRender || wp.serverSideRender.default || wp.serverSideRender;
	const options = values => Object.entries(values).map(([value, label]) => ({ value, label }));

	function Edit({ attributes, setAttributes }) {
		const { taxonomy, termId, size, showTitle, link } = attributes;
		const [search, setSearch] = useState('');
		const [terms, setTerms] = useState([]);
		const [status, setStatus] = useState('');
		const enabled = !!data.taxonomies[taxonomy];
		const taxonomies = options(data.taxonomies);
		if (!enabled) taxonomies.unshift({ value: taxonomy, label: '—' });

		useEffect(() => {
			if (!enabled) return;
			let active = true;
			setStatus('loading');
			const timer = setTimeout(() => {
				const query = new URLSearchParams({ taxonomy, search, selected: termId });
				wp.apiFetch({ path: data.path + '?' + query }).then(result => {
					if (active) {
						setTerms(result);
						setStatus('');
					}
				}).catch(() => {
					if (active) setStatus('error');
				});
			}, 250);
			return () => { active = false; clearTimeout(timer); };
		}, [enabled, taxonomy, search, termId]);

		const controls = el(PanelBody, { title: data.title },
			el(SelectControl, {
				label: data.taxonomy, value: taxonomy, options: taxonomies,
				onChange: value => {
					setTerms([]);
					setSearch('');
					setAttributes({ taxonomy: value, termId: 0 });
				}
			}),
			enabled && el(ComboboxControl, {
				label: data.term, options: terms, value: termId ? String(termId) : null,
				onFilterValueChange: value => setSearch(value || ''),
				onChange: value => { setSearch(''); setAttributes({ termId: Number(value) || 0 }); }
			}),
			enabled && status === 'loading' && el(Spinner),
			enabled && status === 'error' && el('p', { role: 'alert' }, data.error),
			el(SelectControl, {
				label: data.size, options: options(data.sizes), value: size,
				onChange: value => setAttributes({ size: value })
			}),
			el(ToggleControl, { label: data.showTitle, checked: showTitle, onChange: value => setAttributes({ showTitle: value }) }),
			el(ToggleControl, { label: data.link, checked: link, onChange: value => setAttributes({ link: value }) })
		);
		const placeholder = message => el(Placeholder, { label: data.title, icon: 'format-image' }, message);
		return el('div', useBlockProps(),
			el(InspectorControls, null, controls),
			enabled && termId ? el('div', { inert: 'inert' }, el(Preview, {
				block: data.name, attributes, EmptyResponsePlaceholder: () => placeholder(data.empty)
			})) : placeholder(data.choose)
		);
	}

	wp.blocks.registerBlockType(data.name, {
		apiVersion: data.apiVersion, title: data.title, category: 'widgets', icon: 'format-image',
		attributes: data.attributes, supports: { html: false }, edit: Edit, save: () => null
	});
})(window.wp, window.termSnapImage);
