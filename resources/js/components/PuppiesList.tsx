import { PaginatedResponse, type Puppy } from '../types';
import {LikeToggle} from "./LikeToggle";
import { Pagination } from '@/components/pagination';
import { PuppyDelete } from '@/components/puppy-delete';
import { PuppyUpdate } from '@/components/puppy-update';

export function PuppiesList({ paginatedPuppies }: {
    paginatedPuppies: PaginatedResponse<Puppy>,
}) {
    return (
        <>
            <ul className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                {
                    paginatedPuppies.data
                        .map((puppy) => (
                        <PuppyCard key={puppy.id} puppy={puppy} />
                    ))
                }
            </ul>
            <Pagination meta={paginatedPuppies.meta} links={paginatedPuppies.links} className="mt-6" />
        </>
    )
}

function PuppyCard({ puppy } : {puppy: Puppy}) {
    return (
        <li key={puppy.id} className="relative overflow-clip rounded-lg bg-white shadow-md ring ring-black/5 hover:-translate-y-0.5">
            {puppy.can.update && (
                <div className="absolute top-2 right-2">
                    <div className="flex items-center gap-2">
                        <PuppyUpdate puppy={puppy} />
                        <PuppyDelete puppy={puppy} />
                    </div>
                </div>
            )}
            <img
                className="aspect-square object-cover"
                alt={puppy.name}
                src={puppy.imageUrl}
            />
            <div className="gap flex items-center justify-between p-4 text-sm">
                <div className="flex items-center gap-2">
                    <p className="font-semibold">{puppy.name}</p>
                    <span className="text-slate-300">·</span>
                    <p className="text-slate-500">{puppy.trait}</p>
                </div>
                <LikeToggle puppy={puppy} />
            </div>
        </li>
    )
}
