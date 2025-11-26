import { PaginationLinks, PaginationMeta } from '@/types';
import { cn } from '@/lib/utils';
import { Button } from './ui/button';
import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';

export function Pagination ({meta, links, className}:{
    meta: PaginationMeta,
    links: PaginationLinks,
    className?: string
}) {
    return (
        <div className={cn('flex items-center justify-center', className)}>
            <div>
                {links.prev && (
                    <Button variant="ghost" asChild>
                        <Link preserveScroll={true} href={links.prev}>
                            <ChevronLeft className="size-4" />
                            <span>Previous</span>
                        </Link>
                    </Button>
                )}
            </div>
            <p className="text-sm font-medium">Page {meta.current_page} of {meta.last_page}</p>
            <div>
                {links.next && (
                    <Button variant="ghost" asChild>
                        <Link preserveScroll={true} href={links.next}>
                            <span>Next</span>
                            <ChevronRight className="size-4" />
                        </Link>
                    </Button>
                )}
            </div>
        </div>
    )
}
