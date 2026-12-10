// Own domains pass SEO authority; keep in sync with HtmlSanitizer.
const OWN = ['zarvenio.id'];

export function externalRel(url: string): string {
    let host = '';
    try {
        host = new URL(url).hostname;
    } catch {}
    return OWN.some((o) => host === o || host.endsWith(`.${o}`)) ? 'noopener noreferrer' : 'noopener noreferrer nofollow';
}
